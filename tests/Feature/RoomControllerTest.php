<?php

use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfDocument;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('the room grid shows a friendly message when no rooms exist', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('admin.rooms.index'))
        ->assertOk()
        ->assertSee('Ainda não existem quartos registados.')
        ->assertSee('Cadastrar quarto')
        ->assertSee('Gerar relatório PDF');
});

test('a newly registered room receives a code and available status', function () {
    $this->actingAs(User::factory()->admin()->create());
    $roomType = RoomType::factory()->create([
        'name' => 'Deluxe',
        'capacity' => 3,
        'price_per_night' => '35000.00',
    ]);

    $this->get(route('admin.rooms.create'))
        ->assertOk()
        ->assertSee('Deluxe')
        ->assertSee('data-price="35000.00"', false)
        ->assertSee('data-capacity="3"', false)
        ->assertSee('Data de registo')
        ->assertSee(now()->format('d/m/Y'))
        ->assertSee('readonly', false)
        ->assertDontSee('name="created_at"', false);

    $this->post(route('admin.rooms.store'), [
        'room_number' => '101',
        'room_type_id' => $roomType->id,
        'floor' => 1,
        'price_per_night' => '1.00',
        'capacity' => 1,
        'status' => Room::STATUS_OCCUPIED,
        'description' => 'Quarto com varanda',
    ])
        ->assertRedirect(route('admin.rooms.index'))
        ->assertSessionHas('success', 'Quarto cadastrado com sucesso.');

    $room = Room::query()->firstOrFail();

    expect($room->room_code)->toBe('QRT-001')
        ->and($room->status)->toBe(Room::STATUS_AVAILABLE)
        ->and($room->description)->toBe('Quarto com varanda')
        ->and($room->room_type_id)->toBe($roomType->id)
        ->and($room->roomType->price_per_night)->toBe('35000.00')
        ->and($room->price_per_night)->toBeNull()
        ->and($room->capacity)->toBeNull();
});

test('room registration only offers active room types and reports when none are active', function () {
    $this->actingAs(User::factory()->admin()->create());

    $inactiveRoomType = RoomType::factory()->create([
        'name' => 'Tipo Inactivo',
        'status' => false,
    ]);

    $this->get(route('admin.rooms.create'))
        ->assertOk()
        ->assertSee('Não existem tipos de quarto activos.')
        ->assertDontSee($inactiveRoomType->name)
        ->assertSee('disabled', false);

    $activeRoomType = RoomType::factory()->create([
        'name' => 'Tipo Activo',
        'status' => true,
    ]);

    $this->get(route('admin.rooms.create'))
        ->assertOk()
        ->assertSee($activeRoomType->name)
        ->assertDontSee($inactiveRoomType->name);
});

test('inactive room types cannot be submitted for a new room', function () {
    $this->actingAs(User::factory()->admin()->create());
    $inactiveRoomType = RoomType::factory()->create(['status' => false]);

    $this->from(route('admin.rooms.create'))
        ->post(route('admin.rooms.store'), [
            'room_number' => '102',
            'room_type_id' => $inactiveRoomType->id,
            'floor' => 1,
        ])
        ->assertRedirect(route('admin.rooms.create'))
        ->assertInvalid(['room_type_id']);

    $this->assertDatabaseMissing('rooms', ['room_number' => '102']);
});

test('room list and edit show the current room type price and capacity', function () {
    $this->actingAs(User::factory()->admin()->create());
    $roomType = RoomType::factory()->create([
        'name' => 'Suite Associada',
        'capacity' => 4,
        'price_per_night' => '45000.00',
    ]);
    $room = Room::factory()->create([
        'room_type_id' => $roomType->id,
        'room_type' => 'Suite Associada',
        'room_number' => '103',
        'capacity' => null,
        'price_per_night' => null,
    ]);

    $roomType->update([
        'capacity' => 5,
        'price_per_night' => '50000.00',
    ]);

    $this->get(route('admin.rooms.index'))
        ->assertOk()
        ->assertSee('Suite Associada')
        ->assertSee('50.000,00 Kz')
        ->assertSee('5 hóspedes');

    $this->get(route('admin.rooms.edit', $room))
        ->assertOk()
        ->assertSee('value="'.$roomType->id.'"', false)
        ->assertSee('selected', false)
        ->assertSee('data-price="50000.00"', false)
        ->assertSee('data-capacity="5"', false);

    $this->get(route('admin.rooms.show', $room))
        ->assertOk()
        ->assertSee('50.000,00 Kz')
        ->assertSee('5 hóspedes');

    expect($roomType->rooms()->sole()->is($room))->toBeTrue();
});

test('updating a room changes its type and always uses the catalog price', function () {
    $this->actingAs(User::factory()->admin()->create());
    $originalType = RoomType::factory()->create([
        'name' => 'Tipo Original',
        'price_per_night' => '30000.00',
    ]);
    $newType = RoomType::factory()->create([
        'name' => 'Tipo Actualizado',
        'price_per_night' => '60000.00',
        'capacity' => 6,
    ]);
    $room = Room::factory()->create([
        'room_type_id' => $originalType->id,
        'room_type' => $originalType->name,
    ]);

    $this->put(route('admin.rooms.update', $room), [
        'room_number' => $room->room_number,
        'room_type_id' => $newType->id,
        'floor' => $room->floor,
        'status' => Room::STATUS_AVAILABLE,
        'price_per_night' => '1.00',
        'capacity' => 1,
    ])
        ->assertRedirect(route('admin.rooms.show', $room))
        ->assertSessionHas('success');

    expect($room->fresh()->room_type_id)->toBe($newType->id)
        ->and($room->fresh()->roomType->price_per_night)->toBe('60000.00')
        ->and($room->fresh()->roomType->capacity)->toBe(6);

    $this->get(route('admin.rooms.show', $room))
        ->assertOk()
        ->assertSee('60.000,00 Kz');
});

test('room codes are generated sequentially and remain unique', function () {
    $rooms = Room::factory()->count(3)->create();

    expect($rooms->pluck('room_code')->all())->toBe([
        'QRT-001',
        'QRT-002',
        'QRT-003',
    ]);
});

test('the database enforces unique room codes and room numbers', function () {
    $room = Room::factory()->create();

    expect(fn () => DB::table('rooms')->insert([
        'room_code' => $room->room_code,
        'room_number' => 'duplicate-code',
        'room_type' => 'Standard',
        'floor' => 0,
        'capacity' => 1,
        'price_per_night' => 10000,
        'status' => Room::STATUS_AVAILABLE,
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);

    expect(fn () => Room::query()->create([
        'room_number' => $room->room_number,
        'room_type' => 'Standard',
        'floor' => 0,
        'capacity' => 1,
        'price_per_night' => 10000,
        'status' => Room::STATUS_AVAILABLE,
    ]))->toThrow(QueryException::class);
});

test('every room appears in the grid with its details, status and default image', function () {
    $this->actingAs(User::factory()->admin()->create());

    $room = Room::factory()->create([
        'room_number' => '204',
        'room_type' => 'Suite',
        'floor' => 2,
        'capacity' => 3,
        'price_per_night' => '25000.00',
        'status' => Room::STATUS_AVAILABLE,
    ]);

    $this->get(route('admin.rooms.index'))
        ->assertOk()
        ->assertSee('main-grid')
        ->assertSee('grid-info')
        ->assertSee('popular-rooms')
        ->assertSee('dropdown')
        ->assertSee('content')
        ->assertSee($room->room_code)
        ->assertSee('Quarto 204')
        ->assertSee('Suite')
        ->assertSee('25.000,00 Kz')
        ->assertSee(Room::STATUS_AVAILABLE)
        ->assertSee('assest/images/roomgrid-img/pic-1.jpg')
        ->assertSee('Ver detalhes')
        ->assertSee('Editar quarto')
        ->assertSee('Alterar estado')
        ->assertSee('Desactivar quarto')
        ->assertSee('confirm(');
});

test('rooms can be searched by full or partial code and room number and filtered by type and status', function () {
    $this->actingAs(User::factory()->admin()->create());

    $matchingRoom = Room::factory()->create([
        'room_number' => '120',
        'room_type' => 'Suite',
        'status' => Room::STATUS_OCCUPIED,
    ]);
    $otherRoom = Room::factory()->create([
        'room_number' => '305',
        'room_type' => 'Standard',
        'status' => Room::STATUS_AVAILABLE,
    ]);

    $this->get(route('admin.rooms.index', ['search' => $matchingRoom->room_code]))
        ->assertOk()
        ->assertSee('Quarto 120')
        ->assertDontSee('Quarto 305');

    $this->get(route('admin.rooms.index', ['search' => substr($matchingRoom->room_code, 5, 2)]))
        ->assertOk()
        ->assertSee('Quarto 120')
        ->assertDontSee('Quarto 305');

    $this->get(route('admin.rooms.index', ['search' => '05']))
        ->assertOk()
        ->assertSee('Quarto 305')
        ->assertDontSee('Quarto 120');

    $this->get(route('admin.rooms.index', [
        'room_type' => 'Suite',
        'status' => Room::STATUS_OCCUPIED,
    ]))
        ->assertOk()
        ->assertSee('Quarto 120')
        ->assertDontSee('Quarto 305');

    expect($otherRoom->exists)->toBeTrue();
});

test('rooms can be paginated while unfiltered listings include every status', function () {
    $this->actingAs(User::factory()->admin()->create());

    Room::factory()->create([
        'room_number' => 'inactive-room',
        'status' => Room::STATUS_INACTIVE,
        'created_at' => now()->subDay(),
    ]);

    foreach (range(1, 10) as $number) {
        Room::factory()->create(['room_number' => sprintf('2%02d', $number)]);
    }

    $this->get(route('admin.rooms.index'))
        ->assertOk()
        ->assertDontSee('inactive-room')
        ->assertSee('A mostrar 1 a 10 de 11 quartos');

    $this->get(route('admin.rooms.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('inactive-room');
});

test('room images are stored on the public disk and invalid uploads are rejected', function () {
    $this->actingAs(User::factory()->admin()->create());

    Storage::fake('public');
    $roomType = RoomType::factory()->create();

    $this->post(route('admin.rooms.store'), [
        'room_number' => '401',
        'room_type_id' => $roomType->id,
        'floor' => 4,
        'image' => UploadedFile::fake()->createWithContent(
            'room.jpg',
            file_get_contents(public_path('assest/images/roomgrid-img/pic-1.jpg')),
        ),
    ])->assertRedirect(route('admin.rooms.index'));

    $room = Room::query()->firstOrFail();
    expect($room->image)->toStartWith('rooms/');
    Storage::disk('public')->assertExists($room->image);

    $this->from(route('admin.rooms.create'))
        ->post(route('admin.rooms.store'), [
            'room_number' => '402',
            'room_type_id' => $roomType->id,
            'floor' => 4,
            'image' => UploadedFile::fake()->create('room.txt', 10, 'text/plain'),
        ])
        ->assertRedirect(route('admin.rooms.create'))
        ->assertInvalid(['image']);
});

test('a room details page displays its complete information and image fallback', function () {
    $this->actingAs(User::factory()->admin()->create());

    $room = Room::factory()->create([
        'room_number' => '502',
        'room_type' => 'Deluxe',
        'floor' => 5,
        'capacity' => 2,
        'price_per_night' => '37500.50',
        'description' => 'Vista para o jardim.',
    ]);

    $this->get(route('admin.rooms.show', $room))
        ->assertOk()
        ->assertSee($room->room_code)
        ->assertSee('Quarto 502')
        ->assertSee('Deluxe')
        ->assertSee('Vista para o jardim.')
        ->assertSee('37.500,50 Kz')
        ->assertSee($room->created_at->format('d/m/Y'))
        ->assertSee('assest/images/roomgrid-img/pic-1.jpg')
        ->assertSee('Editar quarto')
        ->assertSee('Voltar à grelha');
});

test('editing a room preserves its code and registration timestamp', function () {
    $this->actingAs(User::factory()->admin()->create());

    $roomType = RoomType::factory()->create([
        'name' => 'Suite',
        'price_per_night' => '40000.00',
        'capacity' => 4,
    ]);
    $room = Room::factory()->create([
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
        'room_type_id' => $roomType->id,
        'room_type' => 'Suite',
    ]);
    $code = $room->room_code;
    $createdAt = $room->created_at;

    $this->get(route('admin.rooms.edit', $room))
        ->assertOk()
        ->assertSee('value="12/10/2026"', false)
        ->assertSee('readonly', false)
        ->assertDontSee('name="created_at"', false);

    $this->put(route('admin.rooms.update', $room), [
        'room_number' => $room->room_number,
        'room_type_id' => $roomType->id,
        'floor' => 3,
        'status' => Room::STATUS_RESERVED,
        'created_at' => '2020-01-01 00:00:00',
    ])
        ->assertRedirect(route('admin.rooms.show', $room))
        ->assertSessionHas('success');

    expect($room->fresh()->room_code)->toBe($code)
        ->and($room->fresh()->created_at->format('Y-m-d H:i:s'))->toBe($createdAt->format('Y-m-d H:i:s'))
        ->and($room->fresh()->room_type)->toBe('Suite')
        ->and($room->fresh()->room_type_id)->toBe($roomType->id)
        ->and($room->fresh()->status)->toBe(Room::STATUS_RESERVED);
});

test('room status can be changed through its dedicated route', function () {
    $this->actingAs(User::factory()->admin()->create());

    $room = Room::factory()->create();

    $this->patch(route('admin.rooms.status', $room), [
        'status' => Room::STATUS_MAINTENANCE,
    ])
        ->assertRedirect(route('admin.rooms.index'))
        ->assertSessionHas('success');

    expect($room->fresh()->status)->toBe(Room::STATUS_MAINTENANCE);
});

test('deactivating a room keeps its database record', function () {
    $this->actingAs(User::factory()->admin()->create());

    $room = Room::factory()->create();

    $this->patch(route('admin.rooms.deactivate', $room))
        ->assertRedirect(route('admin.rooms.index'))
        ->assertSessionHas('success');

    expect($room->fresh()->status)->toBe(Room::STATUS_INACTIVE);
    $this->assertDatabaseHas('rooms', ['id' => $room->id]);
});

test('room registration validates required fields and unique room numbers', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->from(route('admin.rooms.create'))
        ->post(route('admin.rooms.store'), [])
        ->assertRedirect(route('admin.rooms.create'))
        ->assertInvalid([
            'room_number',
            'room_type_id',
            'floor',
        ]);

    $room = Room::factory()->create();
    $roomType = RoomType::factory()->create();
    $this->from(route('admin.rooms.create'))
        ->post(route('admin.rooms.store'), [
            'room_number' => $room->room_number,
            'room_type_id' => $roomType->id,
            'floor' => 0,
        ])
        ->assertRedirect(route('admin.rooms.create'))
        ->assertInvalid(['room_number']);

    expect(Room::query()->count())->toBe(1);
});

test('room reports download valid PDFs with all room data when unfiltered', function () {
    $this->actingAs(User::factory()->admin()->create());

    $room = Room::factory()->create([
        'room_number' => '701',
        'room_type' => 'Suite',
        'floor' => 7,
        'capacity' => 4,
        'price_per_night' => 45000,
    ]);

    $response = $this->get(route('admin.rooms.report'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition', 'attachment; filename=relatorio-quartos.pdf');

    expect(substr($response->getContent(), 0, 5))->toBe('%PDF-');

    $this->view('admin.room.report.index', [
        'rooms' => collect([$room]),
        'filters' => [],
        'generatedAt' => now(),
    ])
        ->assertSee('SGH — Sistema de Gestão Hoteleira')
        ->assertSee('Relatório de quartos')
        ->assertSee('Data de geração:')
        ->assertSee($room->room_code)
        ->assertSee('701')
        ->assertSee('Suite')
        ->assertSee('45.000,00 Kz')
        ->assertSee(Room::STATUS_AVAILABLE)
        ->assertSee($room->created_at->format('d/m/Y'));
});

test('room report filters by type, status and registration date', function () {
    $this->actingAs(User::factory()->admin()->create());

    $matchingRoom = Room::factory()->create([
        'room_type' => 'Suite',
        'status' => Room::STATUS_AVAILABLE,
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);
    Room::factory()->create([
        'room_type' => 'Suite',
        'status' => Room::STATUS_AVAILABLE,
        'created_at' => Carbon::parse('2026-10-11 09:00:00'),
    ]);
    Room::factory()->create([
        'room_type' => 'Standard',
        'status' => Room::STATUS_AVAILABLE,
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);

    $pdf = Mockery::mock(DomPdfDocument::class);
    $pdf->shouldReceive('setPaper')->once()->with('a4', 'landscape')->andReturnSelf();
    $pdf->shouldReceive('download')
        ->once()
        ->with('relatorio-quartos.pdf')
        ->andReturn(response('PDF', 200, ['Content-Type' => 'application/pdf']));
    Pdf::shouldReceive('loadView')
        ->once()
        ->with('admin.room.report.index', Mockery::on(function (array $data) use ($matchingRoom): bool {
            return $data['rooms']->modelKeys() === [$matchingRoom->id]
                && $data['filters']['room_type'] === 'Suite'
                && $data['filters']['status'] === Room::STATUS_AVAILABLE
                && $data['filters']['start_date'] === '2026-10-12'
                && $data['filters']['end_date'] === '2026-10-12';
        }))
        ->andReturn($pdf);

    $this->get(route('admin.rooms.report', [
        'room_type' => 'Suite',
        'status' => Room::STATUS_AVAILABLE,
        'start_date' => '2026-10-12',
        'end_date' => '2026-10-12',
    ]))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});
