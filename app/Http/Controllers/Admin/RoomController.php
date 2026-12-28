<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ReservationStatus;
use App\Enums\RoomStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoomRequest;
use App\Http\Requests\Admin\UpdateRoomRequest;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'room_type_id' => ['nullable', 'integer', 'exists:room_types,id'],
            'status' => ['nullable', Rule::in(RoomStatus::values())],
        ]);

        $search = trim($validated['search'] ?? '');

        $rooms = Room::query()
            ->with('roomType')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('room_code', 'like', "%{$search}%")
                        ->orWhere('room_number', 'like', "%{$search}%");
                });
            })
            ->when($validated['room_type_id'] ?? null, function (Builder $query, int|string $roomTypeId): void {
                $query->where('room_type_id', $roomTypeId);
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.room.list.index', [
            'rooms' => $rooms,
            'search' => $search,
            'roomTypes' => RoomType::query()->orderBy('name')->get(),
            'statuses' => RoomStatus::cases(),
            'filters' => $validated,
        ]);
    }

    public function create(): View
    {
        return view('admin.room.create.index', [
            'roomTypes' => RoomType::query()->where('status', true)->orderBy('name')->get(),
            'statuses' => RoomStatus::cases(),
        ]);
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['image'] = $this->storeRoomImage($request->file('image'));
        $validated['status'] = RoomStatus::Available;

        Room::query()->create($validated);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Quarto cadastrado com sucesso.');
    }

    public function show(Room $room): View
    {
        $room->load(['roomType.features']);

        $activeReservations = $room->reservationRooms()
            ->with(['reservation.guest'])
            ->whereIn('status', ReservationStatus::activeValues())
            ->whereDate('check_out_date', '>=', today())
            ->orderBy('check_in_date')
            ->get();

        $calendarBookings = $room->reservationRooms()
            ->with(['reservation.guest'])
            ->whereIn('status', ReservationStatus::activeValues())
            ->whereDate('check_out_date', '>=', today()->subMonths(2)->startOfMonth())
            ->whereDate('check_in_date', '<=', today()->addMonths(6)->endOfMonth())
            ->orderBy('check_in_date')
            ->get()
            ->map(fn ($reservationRoom): array => [
                'check_in' => $reservationRoom->check_in_date?->toDateString(),
                'check_out' => $reservationRoom->check_out_date?->toDateString(),
                'guest' => $reservationRoom->reservation?->guest?->name ?? 'Hóspede',
                'code' => $reservationRoom->reservation?->code ?? $reservationRoom->reservation?->reservation_code ?? '',
                'status' => $reservationRoom->status?->label() ?? '',
            ])
            ->filter(fn (array $item): bool => $item['check_in'] !== null && $item['check_out'] !== null)
            ->values();

        $featuredService = Service::query()
            ->where('active', true)
            ->orderByRaw("CASE WHEN LOWER(name) LIKE '%pequeno%' THEN 0 ELSE 1 END")
            ->orderBy('id')
            ->first();

        return view('admin.room.details.index', [
            'room' => $room,
            'statuses' => RoomStatus::cases(),
            'upcomingBookings' => $activeReservations->take(4),
            'calendarBookings' => $calendarBookings,
            'featuredService' => $featuredService,
        ]);
    }

    public function edit(Room $room): View
    {
        $room->load('roomType');

        return view('admin.room.edit.index', [
            'room' => $room,
            'roomTypes' => RoomType::query()->orderBy('name')->get(),
            'statuses' => RoomStatus::cases(),
        ]);
    }

    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $validated = $request->validated();
        $oldImage = $room->image;

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeRoomImage($request->file('image'));
        } else {
            unset($validated['image']);
        }

        $room->update($validated);

        if ($request->hasFile('image') && $oldImage !== null) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.rooms.show', $room)
            ->with('success', 'Quarto actualizado com sucesso.');
    }

    public function changeStatus(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(RoomStatus::values())],
        ]);

        $room->update($validated);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Estado do quarto actualizado com sucesso.');
    }

    public function deactivate(Room $room): RedirectResponse
    {
        $room->update(['status' => RoomStatus::Inactive]);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Quarto desactivado com sucesso.');
    }

    public function report(Request $request): Response
    {
        $validated = $request->validate([
            'room_type_id' => ['nullable', 'integer', 'exists:room_types,id'],
            'status' => ['nullable', Rule::in(RoomStatus::values())],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);

        $rooms = Room::query()
            ->with('roomType')
            ->when($validated['room_type_id'] ?? null, function (Builder $query, int|string $roomTypeId): void {
                $query->where('room_type_id', $roomTypeId);
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->when($validated['start_date'] ?? null, function (Builder $query, string $startDate): void {
                $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($validated['end_date'] ?? null, function (Builder $query, string $endDate): void {
                $query->whereDate('created_at', '<=', $endDate);
            })
            ->orderBy('room_number')
            ->get();

        return Pdf::loadView('admin.room.report.index', [
            'rooms' => $rooms,
            'filters' => $validated,
            'generatedAt' => now(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-quartos.pdf');
    }

    private function storeRoomImage(?UploadedFile $image): ?string
    {
        if ($image === null) {
            return null;
        }

        $path = $image->store('rooms', 'public');

        if ($path === false) {
            throw new \RuntimeException('Unable to store the uploaded room image.');
        }

        return $path;
    }
}
