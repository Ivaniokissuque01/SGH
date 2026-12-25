<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\RoomType;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RoomController extends Controller
{
    /**
     * Display the rooms with optional search and filters.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'room_type' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(Room::STATUSES)],
        ]);
        $search = trim($validated['search'] ?? '');
        $roomTypeFilter = trim($validated['room_type'] ?? '');

        $rooms = Room::query()
            ->with('roomType')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('room_code', 'like', "%{$search}%")
                        ->orWhere('room_number', 'like', "%{$search}%");
                });
            })
            ->when($roomTypeFilter !== '', function (Builder $query) use ($roomTypeFilter): void {
                $query->where(function (Builder $query) use ($roomTypeFilter): void {
                    $query->whereHas('roomType', function (Builder $query) use ($roomTypeFilter): void {
                        $query->where('name', $roomTypeFilter);
                    })->orWhere('room_type', $roomTypeFilter);
                });
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.room.lista.index', [
            'rooms' => $rooms,
            'search' => $search,
            'roomTypes' => RoomType::query()->orderBy('name')->get(['id', 'name']),
            'statuses' => Room::STATUSES,
            'filters' => $validated,
            'statusBadgeStyles' => $this->statusBadgeStyles(),
        ]);
    }

    /**
     * Show the room registration form.
     */
    public function create(): View
    {
        $roomTypes = RoomType::query()
            ->where('status', true)
            ->orderBy('name')
            ->get(['id', 'name', 'capacity', 'price_per_night']);

        return view('admin.room.create.create', [
            'roomTypes' => $roomTypes,
        ]);
    }

    /**
     * Store a newly registered room.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_number' => ['required', 'string', 'max:50', 'unique:rooms,room_number'],
            'room_type_id' => [
                'required',
                'integer',
                Rule::exists('room_types', 'id')->where('status', true),
            ],
            'floor' => ['required', 'integer', 'min:0', 'max:65535'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['nullable', 'string', 'max:5000'],
        ], [
            'room_type_id.required' => 'Seleccione um tipo de quarto activo.',
            'room_type_id.exists' => 'O tipo de quarto seleccionado não existe ou está inactivo.',
        ]);

        $roomType = RoomType::query()->findOrFail($validated['room_type_id']);
        $validated['image'] = $this->storeRoomImage($request->file('image'));
        $validated['status'] = Room::STATUS_AVAILABLE;

        Room::query()->create([
            ...$validated,
            'room_type_id' => $roomType->getKey(),
        ]);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Quarto cadastrado com sucesso.');
    }

    /**
     * Display a room's details.
     */
    public function show(Room $room): View
    {
        $room->load('roomType');

        return view('admin.room.details.show', [
            'room' => $room,
            'statusBadgeStyles' => $this->statusBadgeStyles(),
        ]);
    }

    /**
     * Show the room edit form.
     */
    public function edit(Room $room): View
    {
        $room->load('roomType');
        $roomTypes = RoomType::query()
            ->where('status', true)
            ->when($room->room_type_id, function (Builder $query, int $roomTypeId): void {
                $query->orWhereKey($roomTypeId);
            })
            ->orderBy('name')
            ->get(['id', 'name', 'capacity', 'price_per_night', 'status']);

        return view('admin.room.editar.edit', [
            'room' => $room,
            'roomTypes' => $roomTypes,
            'statuses' => Room::STATUSES,
        ]);
    }

    /**
     * Update a room without changing its code or registration timestamp.
     */
    public function update(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'room_number' => ['required', 'string', 'max:50', Rule::unique('rooms', 'room_number')->ignore($room)],
            'room_type_id' => ['required', 'integer', 'exists:room_types,id'],
            'floor' => ['required', 'integer', 'min:0', 'max:65535'],
            'status' => ['required', Rule::in(Room::STATUSES)],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'description' => ['nullable', 'string', 'max:5000'],
        ], [
            'room_type_id.required' => 'Seleccione um tipo de quarto activo.',
            'room_type_id.exists' => 'O tipo de quarto seleccionado não existe.',
        ]);

        $roomType = RoomType::query()->findOrFail($validated['room_type_id']);

        if (! $roomType->status && (int) $roomType->getKey() !== (int) $room->room_type_id) {
            throw ValidationException::withMessages([
                'room_type_id' => 'Não pode associar um quarto a um tipo inactivo.',
            ]);
        }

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

    /**
     * Change a room's operational status.
     */
    public function changeStatus(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Room::STATUSES)],
        ]);

        $room->update($validated);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Estado do quarto actualizado com sucesso.');
    }

    /**
     * Deactivate a room without deleting its record.
     */
    public function deactivate(Room $room): RedirectResponse
    {
        $room->update(['status' => Room::STATUS_INACTIVE]);

        return redirect()
            ->route('admin.rooms.index')
            ->with('success', 'Quarto desactivado com sucesso.');
    }

    /**
     * Download a room report using the selected filters.
     */
    public function report(Request $request): Response
    {
        $validated = $request->validate([
            'room_type' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(Room::STATUSES)],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
            throw ValidationException::withMessages([
                'end_date' => 'A data final deve ser igual ou posterior à data inicial.',
            ]);
        }

        $rooms = Room::query()
            ->with('roomType')
            ->when($validated['room_type'] ?? null, function (Builder $query, string $roomType): void {
                $query->where(function (Builder $query) use ($roomType): void {
                    $query->whereHas('roomType', function (Builder $query) use ($roomType): void {
                        $query->where('name', $roomType);
                    })->orWhere('room_type', $roomType);
                });
            })
            ->when($validated['status'] ?? null, function (Builder $query, string $status): void {
                $query->where('status', $status);
            })
            ->when($startDate !== null, function (Builder $query) use ($startDate): void {
                $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($endDate !== null, function (Builder $query) use ($endDate): void {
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

    /**
     * @return array<string, string>
     */
    private function statusBadgeStyles(): array
    {
        return [
            Room::STATUS_AVAILABLE => 'background-color: #198754;',
            Room::STATUS_OCCUPIED => 'background-color: #dc3545;',
            Room::STATUS_RESERVED => 'background-color: #0d6efd;',
            Room::STATUS_CLEANING => 'background-color: #ffc107; color: #212529;',
            Room::STATUS_MAINTENANCE => 'background-color: #fd7e14;',
            Room::STATUS_INACTIVE => 'background-color: #6c757d;',
        ];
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
