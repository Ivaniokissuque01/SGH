<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoomTypeRequest;
use App\Http\Requests\Admin\UpdateRoomTypeRequest;
use App\Models\Feature;
use App\Models\RoomType;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RoomTypeController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'boolean'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ], [
            'search.string' => 'A pesquisa deve ser um texto.',
            'status.boolean' => 'O estado seleccionado é inválido.',
        ]);

        $filters['search'] = trim($filters['search'] ?? '');

        return view('admin.room-types.list.index', [
            'roomTypes' => $this->filteredRoomTypes($filters)
                ->withCount('rooms')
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

    public function create(): View
    {
        return view('admin.room-types.create.index', [
            'features' => Feature::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreRoomTypeRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $featureIds = $validated['feature_ids'] ?? [];
        unset($validated['feature_ids']);

        $validated['status'] = (bool) $validated['status'];
        $validated['image'] = $this->storeRoomTypeImage($request->file('image'));

        try {
            DB::transaction(function () use ($validated, $featureIds): void {
                $roomType = RoomType::query()->create($validated);
                $roomType->features()->sync($featureIds);
            });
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

    public function show(RoomType $roomType): View
    {
        $roomType->load('features')->loadCount('rooms');

        return view('admin.room-types.details.index', compact('roomType'));
    }

    public function edit(RoomType $roomType): View
    {
        $roomType->load('features');

        return view('admin.room-types.edit.index', [
            'roomType' => $roomType,
            'features' => Feature::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdateRoomTypeRequest $request, RoomType $roomType): RedirectResponse
    {
        $validated = $request->validated();
        $featureIds = $validated['feature_ids'] ?? [];
        unset($validated['feature_ids']);

        $validated['status'] = (bool) $validated['status'];

        $oldImage = $roomType->image;
        $newImage = $this->storeRoomTypeImage($request->file('image'));

        if ($newImage !== null) {
            $validated['image'] = $newImage;
        } else {
            unset($validated['image']);
        }

        try {
            DB::transaction(function () use ($roomType, $validated, $featureIds): void {
                $roomType->update($validated);
                $roomType->features()->sync($featureIds);
            });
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

    public function destroy(RoomType $roomType): RedirectResponse
    {
        if ($roomType->rooms()->exists()) {
            return back()->with('error', 'Não é possível eliminar um tipo de quarto que possui quartos associados.');
        }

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

    public function report(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'name' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'boolean'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:start_date'],
        ], [
            'search.string' => 'A pesquisa deve ser um texto.',
            'end_date.after_or_equal' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);

        $roomTypes = $this->filteredRoomTypes($filters)
            ->withCount('rooms')
            ->orderBy('name')
            ->get();

        return Pdf::loadView('admin.room-types.report.index', [
            'roomTypes' => $roomTypes,
            'filters' => $filters,
            'generatedAt' => now(),
            'totalRoomTypes' => $roomTypes->count(),
            'activeRoomTypes' => $roomTypes->where('status', true)->count(),
            'inactiveRoomTypes' => $roomTypes->where('status', false)->count(),
        ])
            ->setPaper('a4', 'landscape')
            ->download('relatorio-tipos-quartos.pdf');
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
