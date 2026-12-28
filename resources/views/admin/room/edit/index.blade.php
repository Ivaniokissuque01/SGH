@extends('layouts.main')

@section('title', 'Editar quarto')
@section('page_title', 'Editar quarto')

@section('content')
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Editar quarto {{ $room->room_number }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="room_number" class="form-label">Número do quarto</label>
                            <input id="room_number" name="room_number" value="{{ old('room_number', $room->room_number) }}" class="form-control @error('room_number') is-invalid @enderror" required>
                            @error('room_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="room_type_id" class="form-label">Tipo de quarto</label>
                            <select id="room_type_id" name="room_type_id" class="form-control @error('room_type_id') is-invalid @enderror" required>
                                @foreach ($roomTypes as $roomType)
                                    <option value="{{ $roomType->id }}" @selected((string) old('room_type_id', $room->room_type_id) === (string) $roomType->id)>
                                        {{ $roomType->name }} — {{ $roomType->capacity }} {{ $roomType->capacity === 1 ? 'hóspede' : 'hóspedes' }} ({{ number_format((float) $roomType->price_per_night, 2, ',', '.') }} Kz / noite)
                                    </option>
                                @endforeach
                            </select>
                            @error('room_type_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <small class="form-text text-muted">A capacidade é definida no tipo de quarto seleccionado.</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="floor" class="form-label">Piso</label>
                            <input id="floor" type="number" min="0" name="floor" value="{{ old('floor', $room->floor) }}" class="form-control @error('floor') is-invalid @enderror" required>
                            @error('floor')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="capacity" class="form-label">Capacidade do tipo seleccionado</label>
                            <input id="capacity" value="{{ $room->capacity }}" class="form-control" readonly>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="price_per_night_override" class="form-label">Tarifa personalizada (Kz, opcional)</label>
                            <input id="price_per_night_override" type="number" min="0" step="0.01" name="price_per_night_override" value="{{ old('price_per_night_override', $room->price_per_night_override) }}" class="form-control @error('price_per_night_override') is-invalid @enderror">
                            <small class="form-text text-muted">Se vazio, herda a tarifa do tipo de quarto.</small>
                            @error('price_per_night_override')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Estado</label>
                            <select id="status" name="status" class="form-control @error('status') is-invalid @enderror" required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->value }}" @selected(old('status', $room->status->value) === $status->value)>{{ $status->label() }}</option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="image" class="form-label">Substituir imagem (opcional)</label>
                            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('image') is-invalid @enderror">
                            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="created_at" class="form-label">Data de registo</label>
                            <input id="created_at" value="{{ $room->created_at->format('d/m/Y') }}" class="form-control" readonly>
                        </div>
                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Descrição (opcional)</label>
                            <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $room->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    @if ($room->image)
                        <div class="mb-3">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($room->image) }}" alt="Imagem actual do quarto" class="img-fluid rounded" style="max-height: 220px;">
                        </div>
                    @endif
                    <button type="submit" class="btn btn-primary">Guardar alterações</button>
                    <a href="{{ route('admin.rooms.show', $room) }}" class="btn btn-secondary">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
@endsection
