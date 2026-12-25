<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RoomTypeController extends Controller
{
    /**
     * Display room types with optional search and filters.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'boolean'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ], $this->validationMessages());

        $search = trim($filters['search'] ?? '');
        $filters['search'] = $search;

        return view('admin.room-types.list.index', [
            'roomTypes' => $this->filteredRoomTypes($filters)
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
            'capacities' => RoomType::query()
                ->distinct()
                ->orderBy('capacity')
                ->pluck('capacity'),
        ]);
    }

    /**
     * Show the room type registration form.
     */
    public function create(): View
    {
        return view('admin.room-types.create.index');
    }

    /**
     * Store a newly registered room type.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->roomTypeRules(), $this->validationMessages());
        $validated['status'] = (bool) $validated['status'];
        $validated['image'] = $this->storeRoomTypeImage($request->file('image'));

        try {
            RoomType::query()->create($validated);
        } catch (QueryException $exception) {
            if ($validated['image'] !== null) {
                Storage::disk('public')->delete($validated['image']);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar a operação.');
        }

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', 'Tipo de quarto cadastrado com sucesso.');
    }

    /**
     * Display a room type's details.
     */
    public function show(RoomType $roomType): View
    {
        return view('admin.room-types.details.index', compact('roomType'));
    }

    /**
     * Show the room type edit form.
     */
    public function edit(RoomType $roomType): View
    {
        return view('admin.room-types.edit.index', compact('roomType'));
    }

    /**
     * Update a room type while preserving its existing image when none is uploaded.
     */
    public function update(Request $request, RoomType $roomType): RedirectResponse
    {
        $validated = $request->validate(
            $this->roomTypeRules($roomType),
            $this->validationMessages(),
        );
        $validated['status'] = (bool) $validated['status'];

        $oldImage = $roomType->image;
        $newImage = $this->storeRoomTypeImage($request->file('image'));

        if ($newImage !== null) {
            $validated['image'] = $newImage;
        } else {
            unset($validated['image']);
        }

        try {
            $roomType->update($validated);
        } catch (QueryException $exception) {
            if ($newImage !== null) {
                Storage::disk('public')->delete($newImage);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Erro ao processar a operação.');
        }

        if ($newImage !== null && $oldImage !== null) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.room-types.show', $roomType)
            ->with('success', 'Tipo de quarto actualizado com sucesso.');
    }

    /**
     * Delete a room type and its stored image.
     */
    public function destroy(RoomType $roomType): RedirectResponse
    {
        $image = $roomType->image;

        try {
            $roomType->delete();
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'Erro ao processar a operação.');
        }

        if ($image !== null) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', 'Tipo de quarto eliminado com sucesso.');
    }

    /**
     * Activate or deactivate a room type.
     */
    public function toggleStatus(RoomType $roomType): RedirectResponse
    {
        try {
            $roomType->update(['status' => ! $roomType->status]);
        } catch (QueryException $exception) {
            report($exception);

            return back()->with('error', 'Erro ao processar a operação.');
        }

        $message = $roomType->status
            ? 'Tipo de quarto activado com sucesso.'
            : 'Tipo de quarto desactivado com sucesso.';

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', $message);
    }

    /**
     * Display a filtered room type report.
     */
    public function report(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'boolean'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d'],
        ], $this->validationMessages());

        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;

        if ($startDate !== null && $endDate !== null && $endDate < $startDate) {
            throw ValidationException::withMessages([
                'end_date' => 'A data final deve ser igual ou posterior à data inicial.',
            ]);
        }

        $roomTypes = $this->filteredRoomTypes($filters)
            ->orderBy('name')
            ->get();

        return view('admin.room-types.report.index', [
            'roomTypes' => $roomTypes,
            'filters' => $filters,
            'generatedAt' => now(),
            'totalRoomTypes' => $roomTypes->count(),
            'activeRoomTypes' => $roomTypes->where('status', true)->count(),
            'inactiveRoomTypes' => $roomTypes->where('status', false)->count(),
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function roomTypeRules(?RoomType $roomType = null): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('room_types', 'name')->ignore($roomType),
            ],
            'description' => ['nullable', 'string'],
            'capacity' => ['required', 'integer', 'min:1'],
            'price_per_night' => ['required', 'numeric', 'gt:0', 'max:9999999999.99'],
            'features' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'boolean'],
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function filteredRoomTypes(array $filters): Builder
    {
        $search = trim($filters['search'] ?? '');
        $name = trim($filters['name'] ?? '');
        $status = $filters['status'] ?? null;
        $capacity = $filters['capacity'] ?? null;

        return RoomType::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where('name', 'like', "%{$search}%");
            })
            ->when($name !== '', function (Builder $query) use ($name): void {
                $query->where('name', 'like', "%{$name}%");
            })
            ->when($status !== null, function (Builder $query) use ($status): void {
                $query->where('status', (bool) $status);
            })
            ->when($capacity !== null, function (Builder $query) use ($capacity): void {
                $query->where('capacity', $capacity);
            })
            ->when($filters['start_date'] ?? null, function (Builder $query, string $startDate): void {
                $query->whereDate('created_at', '>=', $startDate);
            })
            ->when($filters['end_date'] ?? null, function (Builder $query, string $endDate): void {
                $query->whereDate('created_at', '<=', $endDate);
            });
    }

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'name.required' => 'O nome do tipo de quarto é obrigatório.',
            'name.string' => 'O nome do tipo de quarto deve ser um texto.',
            'name.max' => 'O nome do tipo de quarto não pode exceder 255 caracteres.',
            'name.unique' => 'Já existe um tipo de quarto com este nome.',
            'description.string' => 'A descrição deve ser um texto.',
            'capacity.required' => 'A capacidade máxima é obrigatória.',
            'capacity.integer' => 'A capacidade máxima deve ser um número inteiro.',
            'capacity.min' => 'A capacidade máxima deve ser pelo menos 1.',
            'price_per_night.required' => 'O preço por noite é obrigatório.',
            'price_per_night.numeric' => 'O preço por noite deve ser numérico.',
            'price_per_night.gt' => 'O preço por noite deve ser superior a zero.',
            'price_per_night.max' => 'O preço por noite excede o valor permitido.',
            'features.string' => 'As características devem ser um texto.',
            'image.image' => 'O ficheiro deve ser uma imagem válida.',
            'image.mimes' => 'A imagem deve estar no formato JPG, PNG ou WEBP.',
            'image.max' => 'A imagem não pode exceder 2 MB.',
            'status.required' => 'O estado é obrigatório.',
            'status.boolean' => 'O estado seleccionado é inválido.',
            'search.string' => 'A pesquisa deve ser um texto.',
            'search.max' => 'A pesquisa não pode exceder 255 caracteres.',
            'start_date.date_format' => 'A data inicial é inválida.',
            'end_date.date_format' => 'A data final é inválida.',
        ];
    }

    private function storeRoomTypeImage(?UploadedFile $image): ?string
    {
        if ($image === null) {
            return null;
        }

        $path = $image->store('room-types', 'public');

        if ($path === false) {
            throw new \RuntimeException('Unable to store the uploaded room type image.');
        }

        return $path;
    }
}
