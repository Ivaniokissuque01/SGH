<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Models\ActivityLog;
use App\Models\Consumption;
use App\Models\Reservation;
use App\Models\ReservationRoom;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Regras de negócio para lançamento e remoção de consumos nas reservas.
 *
 * Centralizar esta lógica num Service mantém os controllers enxutos e garante que
 * snapshot de preço, recálculo do total da reserva e auditoria ocorrem sempre
 * dentro de uma única transação de base de dados (atomicidade).
 */
class ConsumptionService
{
    /**
     * Regista um consumo numa reserva, congelando o preço atual do serviço (snapshot)
     * e recalculando imediatamente os totais da reserva.
     *
     * @param  array{
     *     reservation_id: int,
     *     reservation_room_id?: int|null,
     *     service_id: int,
     *     quantity: int,
     *     consumed_at?: string|null,
     *     notes?: string|null,
     * }  $data
     */
    public function record(array $data, ?string $ipAddress = null): Consumption
    {
        return DB::transaction(function () use ($data, $ipAddress): Consumption {
            $reservation = Reservation::query()->findOrFail($data['reservation_id']);
            $service = Service::query()->findOrFail($data['service_id']);

            // Não permite lançar consumos em reservas canceladas ou de não comparecimento.
            if (in_array($reservation->status, [ReservationStatus::Cancelled, ReservationStatus::NoShow], true)) {
                throw ValidationException::withMessages([
                    'reservation_id' => 'Não é possível lançar consumos numa reserva cancelada ou marcada como não compareceu.',
                ]);
            }

            // Só permite lançar serviços que estejam activos no catálogo.
            if (! $service->active) {
                throw ValidationException::withMessages([
                    'service_id' => 'Este serviço está inactivo e não pode ser lançado.',
                ]);
            }

            // Se um quarto específico da reserva foi indicado, garante que pertence à mesma reserva.
            $reservationRoomId = $data['reservation_room_id'] ?? null;
            if ($reservationRoomId !== null) {
                $belongsToReservation = ReservationRoom::query()
                    ->whereKey($reservationRoomId)
                    ->where('reservation_id', $reservation->id)
                    ->exists();

                if (! $belongsToReservation) {
                    throw ValidationException::withMessages([
                        'reservation_room_id' => 'O quarto seleccionado não pertence à reserva indicada.',
                    ]);
                }
            }

            // Snapshot financeiro: guarda o preço do serviço no momento exato do lançamento.
            // total_price não é armazenado na tabela (calculado como quantity * unit_price via accessor).
            $unitPrice = (float) $service->unit_price;
            $quantity = (int) $data['quantity'];
            $computedTotal = round($unitPrice * $quantity, 2);

            $consumption = Consumption::query()->create([
                'reservation_id' => $reservation->id,
                'reservation_room_id' => $reservationRoomId,
                'service_id' => $service->id,
                // Nullable enquanto a autenticação estiver desativada (Fase 6).
                'recorded_by' => Auth::id(),
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'consumed_at' => $data['consumed_at'] ?? now(),
                'notes' => $data['notes'] ?? null,
            ]);

            $this->recalculateReservationTotals($reservation);

            ActivityLog::query()->create([
                'user_id' => Auth::id(),
                'action' => 'consumption.recorded',
                'subject_type' => Consumption::class,
                'subject_id' => $consumption->id,
                'properties' => [
                    'reservation_code' => $reservation->reservation_code,
                    'service_name' => $service->name,
                    'quantity' => $quantity,
                    'total_price' => $computedTotal,
                ],
                'ip_address' => $ipAddress,
            ]);

            return $consumption;
        });
    }

    /**
     * Remove um consumo e recalcula o total da reserva dentro de uma transação.
     */
    public function delete(Consumption $consumption, ?string $ipAddress = null): void
    {
        DB::transaction(function () use ($consumption, $ipAddress): void {
            $reservation = $consumption->reservation;
            $snapshot = [
                'reservation_code' => $reservation?->reservation_code,
                'service_id' => $consumption->service_id,
                'quantity' => $consumption->quantity,
                'total_price' => (float) $consumption->total_price,
            ];
            $consumptionId = $consumption->id;

            $consumption->delete();

            if ($reservation !== null) {
                $this->recalculateReservationTotals($reservation);
            }

            ActivityLog::query()->create([
                'user_id' => Auth::id(),
                'action' => 'consumption.deleted',
                'subject_type' => Consumption::class,
                'subject_id' => $consumptionId,
                'properties' => $snapshot,
                'ip_address' => $ipAddress,
            ]);
        });
    }

    /**
     * Recalcula imposto (IVA configurável em settings) e total geral da reserva
     * somando diárias dos quartos + consumos − desconto.
     */
    public function recalculateReservationTotals(Reservation $reservation): void
    {
        $roomsSubtotal = (float) $reservation->reservationRooms()->sum('subtotal_amount');

        $consumptions = $reservation->consumptions()->with('service')->get();
        $servicesSubtotal = (float) $consumptions->sum(fn (Consumption $item): float => $item->quantity * (float) $item->unit_price);

        // Aplica IVA apenas aos serviços marcados como tributáveis (is_taxable = true).
        $taxRate = (float) Setting::getValue('finance.tax_rate', 0);
        $taxableServices = (float) $consumptions
            ->filter(fn (Consumption $item): bool => (bool) ($item->service?->is_taxable ?? false))
            ->sum(fn (Consumption $item): float => $item->quantity * (float) $item->unit_price);

        $discount = (float) $reservation->discount_amount;
        $taxableBase = max(0, $roomsSubtotal + $taxableServices - $discount);
        $taxAmount = round($taxableBase * ($taxRate / 100), 2);
        $grandTotal = round(max(0, $roomsSubtotal + $servicesSubtotal - $discount) + $taxAmount, 2);

        $reservation->forceFill([
            'tax_amount' => $taxAmount,
            'total_amount' => $grandTotal,
        ])->save();
    }
}
