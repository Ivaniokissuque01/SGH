<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomTypeController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = $validated['search'] ?? null;

        $roomTypes = RoomType::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.RoomTypes.list.index',
            compact('roomTypes', 'search')
        );
    }

    public function create()
    {
        return view('admin.RoomTypes.create.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:room_types,name'],
            'description' => ['nullable', 'string'],
            'capacity' => ['required', 'integer', 'min:1'],
            'price_per_night' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);

        RoomType::create($data);

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', 'Tipo de quarto cadastrado com sucesso!');
    }

    public function show(RoomType $roomType)
    {
        return view(
            'admin.RoomTypes.details.index',
            compact('roomType')
        );
    }

    public function edit(RoomType $roomType)
    {
        return view(
            'admin.RoomTypes.edit.index',
            compact('roomType')
        );
    }

    public function update(Request $request, RoomType $roomType)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('room_types', 'name')->ignore($roomType->id),
            ],
            'description' => ['nullable', 'string'],
            'capacity' => ['required', 'integer', 'min:1'],
            'price_per_night' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ]);

        $roomType->update($data);

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', 'Tipo de quarto actualizado com sucesso!');
    }

    public function destroy(RoomType $roomType)
    {
        $roomType->delete();

        return redirect()
            ->route('admin.room-types.index')
            ->with('success', 'Tipo de quarto eliminado com sucesso!');
    }

    public function report(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = $validated['search'] ?? null;

        $roomTypes = RoomType::query()
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view(
            'admin.RoomTypes.report.index',
            compact('roomTypes')
        );
    }
}
