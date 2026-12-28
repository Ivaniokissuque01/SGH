<?php

use App\Models\Feature;
use App\Models\RoomType;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('room types can be registered with a stored image and rendered in Kz', function () {
    authenticateAsAdmin($this);

    Storage::fake('public');
    $features = collect([
        Feature::query()->create(['name' => 'Ar condicionado']),
        Feature::query()->create(['name' => 'Wi-Fi']),
    ]);

    $this->post(route('admin.room-types.store'), [
        'name' => 'Suite Deluxe',
        'description' => 'Quarto com varanda.',
        'capacity' => 2,
        'price_per_night' => '45000.00',
        'feature_ids' => $features->pluck('id')->all(),
        'image' => UploadedFile::fake()->createWithContent(
            'suite.jpg',
            file_get_contents(public_path('assest/images/roomgrid-img/pic-1.jpg')),
        ),
        'status' => '1',
    ])
        ->assertRedirect(route('admin.room-types.index'))
        ->assertSessionHas('success', 'Tipo de quarto cadastrado com sucesso.');

    $roomType = RoomType::query()->firstOrFail();

    expect($roomType->name)->toBe('Suite Deluxe')
        ->and($roomType->capacity)->toBe(2)
        ->and($roomType->price_per_night)->toBe('45000.00')
        ->and($roomType->status)->toBeTrue()
        ->and($roomType->features->modelKeys())->toBe($features->pluck('id')->all());

    Storage::disk('public')->assertExists($roomType->image);

    $this->get(route('admin.room-types.show', $roomType))
        ->assertOk()
        ->assertSee('Ar condicionado')
        ->assertSee('Wi-Fi');
});

test('room type names are unique and invalid numeric values preserve submitted input', function () {
    authenticateAsAdmin($this);

    $roomType = RoomType::factory()->create(['name' => 'Suite Deluxe']);

    $this->from(route('admin.room-types.create'))
        ->post(route('admin.room-types.store'), [
            'name' => 'Suite Deluxe',
            'capacity' => 2,
            'price_per_night' => '45000.00',
            'status' => '1',
        ])
        ->assertRedirect(route('admin.room-types.create'))
        ->assertSessionHasErrors(['name' => 'Já existe um tipo de quarto com este nome.'])
        ->assertSessionHas('_old_input.name', 'Suite Deluxe');

    expect(fn () => DB::table('room_types')->insert([
        'name' => $roomType->name,
        'capacity' => 1,
        'price_per_night' => '10000.00',
        'status' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});

test('room types can be edited, toggled and deleted when unused', function () {
    authenticateAsAdmin($this);

    Storage::fake('public');

    $roomType = RoomType::factory()->create([
        'name' => 'Suite Presidencial',
        'image' => 'room-types/presidential.jpg',
    ]);
    Storage::disk('public')->put($roomType->image, 'room image');

    $this->patch(route('admin.room-types.toggle-status', $roomType))
        ->assertRedirect(route('admin.room-types.index'));

    expect($roomType->fresh()->status)->toBeFalse();

    $this->delete(route('admin.room-types.destroy', $roomType))
        ->assertRedirect(route('admin.room-types.index'))
        ->assertSessionHas('success', 'Tipo de quarto eliminado com sucesso.');

    $this->assertDatabaseMissing('room_types', ['id' => $roomType->id]);
    Storage::disk('public')->assertMissing('room-types/presidential.jpg');
});

test('selected room type features are synced and unknown feature ids are rejected', function () {
    authenticateAsAdmin($this);

    $selectedFeature = Feature::query()->create(['name' => 'Wi-Fi']);
    $otherFeature = Feature::query()->create(['name' => 'Varanda']);
    $roomType = RoomType::factory()->create();
    $roomType->features()->attach($selectedFeature);

    $this->put(route('admin.room-types.update', $roomType), [
        'name' => $roomType->name,
        'capacity' => $roomType->capacity,
        'price_per_night' => $roomType->price_per_night,
        'feature_ids' => [$otherFeature->id],
        'status' => '1',
    ])
        ->assertRedirect(route('admin.room-types.show', $roomType))
        ->assertSessionHas('success');

    expect($roomType->fresh()->features->modelKeys())->toBe([$otherFeature->id]);

    $this->from(route('admin.room-types.edit', $roomType))
        ->put(route('admin.room-types.update', $roomType), [
            'name' => $roomType->name,
            'capacity' => $roomType->capacity,
            'price_per_night' => $roomType->price_per_night,
            'feature_ids' => [999999],
            'status' => '1',
        ])
        ->assertRedirect(route('admin.room-types.edit', $roomType))
        ->assertSessionHasErrors('feature_ids.0');

    expect($roomType->fresh()->features->modelKeys())->toBe([$otherFeature->id]);
});

test('room type reports download a valid PDF', function () {
    authenticateAsAdmin($this);

    RoomType::factory()->create([
        'name' => 'Suite Deluxe',
        'capacity' => 2,
        'price_per_night' => '45000.00',
        'status' => true,
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);

    $response = $this->get(route('admin.room-types.report', [
        'name' => 'Suite Deluxe',
        'status' => '1',
        'start_date' => '2026-10-12',
        'end_date' => '2026-10-12',
    ]))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition', 'attachment; filename=relatorio-tipos-quartos.pdf');

    expect(substr($response->getContent(), 0, 5))->toBe('%PDF-');
});
