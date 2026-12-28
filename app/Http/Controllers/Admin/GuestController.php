<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DocumentType;
use App\Enums\EntityStatus;
use App\Enums\GuestType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreGuestRequest;
use App\Http\Requests\Admin\UpdateGuestRequest;
use App\Models\Guest;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GuestController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', Rule::in(GuestType::values())],
            'document_type' => ['nullable', Rule::in(DocumentType::values())],
            'nationality' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(EntityStatus::values())],
        ]);

        $filters['search'] = trim($filters['search'] ?? '');
        $filters['nationality'] = trim($filters['nationality'] ?? '');

        return view('admin.guests.list.index', [
            'guests' => $this->filteredGuests($filters)
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
            'guestTypes' => GuestType::cases(),
            'documentTypes' => DocumentType::cases(),
            'statuses' => EntityStatus::cases(),
            'nationalities' => Guest::query()
                ->whereNotNull('nationality')
                ->where('nationality', '!=', '')
                ->distinct()
                ->orderBy('nationality')
                ->pluck('nationality'),
        ]);
    }

    public function create(): View
    {
        return view('admin.guests.create.index', [
            'guestTypes' => GuestType::cases(),
            'documentTypes' => DocumentType::cases(),
            'statuses' => EntityStatus::cases(),
        ]);
    }

    public function store(StoreGuestRequest $request): RedirectResponse
    {
        try {
            Guest::query()->create($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.guests.index')
            ->with('success', 'Hóspede cadastrado com sucesso.');
    }

    public function show(Guest $guest): View
    {
        return view('admin.guests.details.index', compact('guest'));
    }

    public function edit(Guest $guest): View
    {
        return view('admin.guests.edit.index', [
            'guest' => $guest,
            'guestTypes' => GuestType::cases(),
            'documentTypes' => DocumentType::cases(),
            'statuses' => EntityStatus::cases(),
        ]);
    }

    public function update(UpdateGuestRequest $request, Guest $guest): RedirectResponse
    {
        try {
            $guest->update($request->validated());
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.guests.show', $guest)
            ->with('success', 'Hóspede actualizado com sucesso.');
    }

    public function destroy(Guest $guest): RedirectResponse
    {
        if ($guest->reservations()->exists() || $guest->invoices()->exists()) {
            return back()->with('error', 'Não é possível eliminar um hóspede com reservas ou facturas associadas.');
        }

        try {
            $guest->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.guests.index')
            ->with('success', 'Hóspede eliminado com sucesso.');
    }

    public function report(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'type' => ['nullable', Rule::in(GuestType::values())],
            'document_type' => ['nullable', Rule::in(DocumentType::values())],
            'nationality' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(EntityStatus::values())],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);

        $guests = $this->filteredGuests($filters)
            ->orderBy('name')
            ->get();

        return Pdf::loadView('admin.guests.report.index', [
            'guests' => $guests,
            'filters' => $filters,
            'generatedAt' => now(),
            'totalGuests' => $guests->count(),
            'nationalitiesCount' => $guests->pluck('nationality')->filter()->unique()->count(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-hospedes.pdf');
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function filteredGuests(array $filters): Builder
    {
        $search = trim($filters['search'] ?? '');
        $type = $filters['type'] ?? null;
        $documentType = $filters['document_type'] ?? null;
        $nationality = trim($filters['nationality'] ?? '');
        $status = $filters['status'] ?? null;

        return Guest::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('guest_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('company_name', 'like', "%{$search}%")
                        ->orWhere('tax_id', 'like', "%{$search}%")
                        ->orWhere('document_number', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($type !== null && $type !== '', function (Builder $query) use ($type): void {
                $query->where('type', $type);
            })
            ->when($documentType !== null && $documentType !== '', function (Builder $query) use ($documentType): void {
                $query->where('document_type', $documentType);
            })
            ->when($nationality !== '', function (Builder $query) use ($nationality): void {
                $query->where('nationality', 'like', "%{$nationality}%");
            })
            ->when($status !== null && $status !== '', function (Builder $query) use ($status): void {
                $query->where('status', $status);
            })
            ->when($filters['start_date'] ?? null, function (Builder $query, string $startDate): void {
                $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($filters['end_date'] ?? null, function (Builder $query, string $endDate): void {
                $query->whereDate('created_at', '<=', $endDate);
            });
    }
}
