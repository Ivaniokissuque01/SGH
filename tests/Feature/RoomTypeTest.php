<?php

use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

uses(RefreshDatabase::class);

test('guests cannot access room type management', function () {
    $this->get(route('admin.room-types.index'))
        ->assertRedirect(route('login'));
});

test('room types can be registered with a stored image and rendered in Kz', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('admin.room-types.create'))
        ->assertOk()
        ->assertSee('Nome do tipo de quarto')
        ->assertSee('Capacidade máxima')
        ->assertSee('Preço por noite (Kz)')
        ->assertSee('Características');

    $this->post(route('admin.room-types.store'), [
        'name' => 'Suite Deluxe',
        'description' => 'Quarto com varanda.',
        'capacity' => 2,
        'price_per_night' => '45000.00',
        'features' => 'Ar condicionado, televisão e Wi-Fi.',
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
        ->and($roomType->image)->toStartWith('room-types/');

    Storage::disk('public')->assertExists($roomType->image);

    $this->get(route('admin.room-types.index'))
        ->assertOk()
        ->assertSee('Suite Deluxe')
        ->assertSee('45.000,00 Kz');
});

test('room type names are unique and invalid numeric values preserve submitted input', function () {
    $this->actingAs(User::factory()->admin()->create());
    $roomType = RoomType::factory()->create(['name' => 'Suite Deluxe']);

    $this->from(route('admin.room-types.create'))
        ->post(route('admin.room-types.store'), [])
        ->assertRedirect(route('admin.room-types.create'))
        ->assertSessionHasErrors(['name', 'capacity', 'price_per_night', 'status']);

    $this->from(route('admin.room-types.create'))
        ->post(route('admin.room-types.store'), [
            'name' => 'Suite Deluxe',
            'capacity' => 2,
            'price_per_night' => '45000.00',
            'status' => '1',
        ])
        ->assertRedirect(route('admin.room-types.create'))
        ->assertSessionHas('errors', function ($errors): bool {
            return $errors->first('name') === 'Já existe um tipo de quarto com este nome.';
        })
        ->assertSessionHas('_old_input.name', 'Suite Deluxe');

    expect(fn () => DB::table('room_types')->insert([
        'name' => $roomType->name,
        'capacity' => 1,
        'price_per_night' => '10000.00',
        'status' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);

    $this->from(route('admin.room-types.create'))
        ->post(route('admin.room-types.store'), [
            'name' => 'Quarto Inválido',
            'capacity' => 0,
            'price_per_night' => 0,
            'status' => '1',
        ])
        ->assertRedirect(route('admin.room-types.create'))
        ->assertSessionHasErrors(['capacity', 'price_per_night']);
});

test('room type images must be valid and cannot exceed two megabytes', function () {
    $this->actingAs(User::factory()->admin()->create());

    $validRoomTypeData = [
        'name' => 'Suite Imagem',
        'capacity' => 2,
        'price_per_night' => '25000.00',
        'status' => '1',
    ];

    $this->from(route('admin.room-types.create'))
        ->post(route('admin.room-types.store'), [
            ...$validRoomTypeData,
            'image' => UploadedFile::fake()->create('document.txt', 10, 'text/plain'),
        ])
        ->assertRedirect(route('admin.room-types.create'))
        ->assertSessionHas('errors', function ($errors): bool {
            return $errors->first('image') === 'O ficheiro deve ser uma imagem válida.';
        });

    $oversizedImage = UploadedFile::fake()
        ->createWithContent(
            'large-suite.jpg',
            file_get_contents(public_path('assest/images/roomgrid-img/pic-1.jpg')),
        )
        ->size(2049);

    $this->from(route('admin.room-types.create'))
        ->post(route('admin.room-types.store'), [
            ...$validRoomTypeData,
            'image' => $oversizedImage,
        ])
        ->assertRedirect(route('admin.room-types.create'))
        ->assertSessionHas('errors', function ($errors): bool {
            return $errors->first('image') === 'A imagem não pode exceder 2 MB.';
        });
});

test('room type search status and capacity filters work and results are paginated', function () {
    $this->actingAs(User::factory()->admin()->create());

    RoomType::factory()->create([
        'name' => 'Suite Deluxe Inactiva',
        'capacity' => 2,
        'status' => false,
    ]);
    RoomType::factory()->create([
        'name' => 'Suite Deluxe Activa',
        'capacity' => 2,
        'status' => true,
    ]);
    RoomType::factory()->create([
        'name' => 'Suite Standard Inactiva',
        'capacity' => 3,
        'status' => false,
    ]);

    $this->get(route('admin.room-types.index', [
        'search' => 'Deluxe',
        'status' => '0',
        'capacity' => '2',
    ]))
        ->assertOk()
        ->assertSee('Suite Deluxe Inactiva')
        ->assertDontSee('Suite Deluxe Activa')
        ->assertDontSee('Suite Standard Inactiva');

    RoomType::factory()->create([
        'name' => 'Tipo Antigo',
        'created_at' => now()->subDay(),
    ]);
    RoomType::factory()->count(10)->create();

    $this->get(route('admin.room-types.index'))
        ->assertOk()
        ->assertSee('A mostrar 1 a 10 de 14 tipos de quartos')
        ->assertDontSee('Tipo Antigo');

    $this->get(route('admin.room-types.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('Tipo Antigo');
});

test('invalid listing filters return a Portuguese validation error', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->from(route('admin.room-types.index'))
        ->get(route('admin.room-types.index', ['status' => 'invalid']))
        ->assertRedirect(route('admin.room-types.index'))
        ->assertSessionHasErrors([
            'status' => 'O estado seleccionado é inválido.',
        ]);
});

test('the room type listing displays validation feedback', function () {
    $this->actingAs(User::factory()->admin()->create());

    $errors = (new ViewErrorBag)->put(
        'default',
        new MessageBag(['status' => 'O estado seleccionado é inválido.']),
    );

    $this->view('admin.room-types.lista.index', [
        'roomTypes' => RoomType::query()->paginate(10),
        'filters' => [],
        'capacities' => collect(),
        'errors' => $errors,
    ])
        ->assertSee('Verifique os campos indicados:')
        ->assertSee('O estado seleccionado é inválido.');
});

test('a room type can be edited without a duplicate name error and its image is replaced', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->admin()->create());

    $roomType = RoomType::factory()->create([
        'name' => 'Suite Deluxe',
        'image' => 'room-types/old-image.jpg',
    ]);
    Storage::disk('public')->put($roomType->image, 'old image');

    $this->get(route('admin.room-types.edit', $roomType))
        ->assertOk()
        ->assertSee('value="Suite Deluxe"', false)
        ->assertSee('Substituir imagem');

    $this->put(route('admin.room-types.update', $roomType), [
        'name' => 'Suite Deluxe',
        'description' => 'Descrição actualizada.',
        'capacity' => 3,
        'price_per_night' => '50000.00',
        'features' => 'Varanda e Wi-Fi.',
        'image' => UploadedFile::fake()->createWithContent(
            'new-suite.jpg',
            file_get_contents(public_path('assest/images/roomgrid-img/pic-1.jpg')),
        ),
        'status' => '0',
    ])
        ->assertRedirect(route('admin.room-types.show', $roomType))
        ->assertSessionHas('success', 'Tipo de quarto actualizado com sucesso.');

    $roomType = $roomType->fresh();

    expect($roomType->name)->toBe('Suite Deluxe')
        ->and($roomType->capacity)->toBe(3)
        ->and($roomType->status)->toBeFalse()
        ->and($roomType->image)->not->toBe('room-types/old-image.jpg');

    Storage::disk('public')->assertMissing('room-types/old-image.jpg');
    Storage::disk('public')->assertExists($roomType->image);
});

test('room type details display complete information and deletion removes its image', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->admin()->create());

    $roomType = RoomType::factory()->create([
        'name' => 'Suite Presidencial',
        'description' => 'Vista para o mar.',
        'features' => "Ar condicionado\nWi-Fi",
        'capacity' => 4,
        'price_per_night' => '125000.00',
        'image' => 'room-types/presidential.jpg',
    ]);
    Storage::disk('public')->put($roomType->image, 'room image');

    $this->get(route('admin.room-types.show', $roomType))
        ->assertOk()
        ->assertSee('Suite Presidencial')
        ->assertSee('Vista para o mar.')
        ->assertSee('125.000,00 Kz')
        ->assertSee('Ar condicionado')
        ->assertSee($roomType->created_at->format('d/m/Y'));

    $this->delete(route('admin.room-types.destroy', $roomType))
        ->assertRedirect(route('admin.room-types.index'))
        ->assertSessionHas('success', 'Tipo de quarto eliminado com sucesso.');

    $this->assertDatabaseMissing('room_types', ['id' => $roomType->id]);
    Storage::disk('public')->assertMissing('room-types/presidential.jpg');
});

test('room types can be activated and deactivated', function () {
    $this->actingAs(User::factory()->admin()->create());
    $roomType = RoomType::factory()->create(['status' => true]);

    $this->patch(route('admin.room-types.toggle-status', $roomType))
        ->assertRedirect(route('admin.room-types.index'))
        ->assertSessionHas('success', 'Tipo de quarto desactivado com sucesso.');

    expect($roomType->fresh()->status)->toBeFalse();

    $this->patch(route('admin.room-types.toggle-status', $roomType))
        ->assertRedirect(route('admin.room-types.index'))
        ->assertSessionHas('success', 'Tipo de quarto activado com sucesso.');

    expect($roomType->fresh()->status)->toBeTrue();
});

test('room type reports filter records and include price capacity and status totals', function () {
    $this->actingAs(User::factory()->admin()->create());

    $matchingRoomType = RoomType::factory()->create([
        'name' => 'Suite Deluxe',
        'capacity' => 2,
        'price_per_night' => '45000.00',
        'status' => true,
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);
    RoomType::factory()->create([
        'name' => 'Suite Deluxe Antiga',
        'status' => true,
        'created_at' => Carbon::parse('2026-10-11 09:00:00'),
    ]);
    RoomType::factory()->create([
        'name' => 'Suite Standard',
        'status' => false,
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);

    $this->get(route('admin.room-types.report', [
        'name' => 'Suite Deluxe',
        'status' => '1',
        'start_date' => '2026-10-12',
        'end_date' => '2026-10-12',
    ]))
        ->assertOk()
        ->assertViewIs('admin.room-types.report.report')
        ->assertViewHas('roomTypes', fn ($roomTypes) => $roomTypes->modelKeys() === [$matchingRoomType->id])
        ->assertViewHas('totalRoomTypes', 1)
        ->assertViewHas('activeRoomTypes', 1)
        ->assertViewHas('inactiveRoomTypes', 0)
        ->assertSee('Suite Deluxe')
        ->assertSee('45.000,00 Kz')
        ->assertSee('2 pessoas')
        ->assertDontSee('Suite Standard');
});

test('room type status defaults to active in the database', function () {
    $roomType = RoomType::query()->create([
        'name' => 'Quarto Padrão',
        'capacity' => 1,
        'price_per_night' => '15000.00',
    ]);

    expect($roomType->fresh()->status)->toBeTrue();
});
