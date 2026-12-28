<?php

use App\Enums\RoomStatus;
use App\Models\Room;
use App\Models\RoomType;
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
    authenticateAsAdmin($this);

    $this->get(route('admin.rooms.index'))
        ->assertOk()
        ->assertSee('Ainda não existem quartos registados.')
        ->assertSee('Cadastrar quarto')
        ->assertSee('Gerar relatório PDF');
});

test('a newly registered room receives a code, links to room type and defaults to available', function () {
    authenticateAsAdmin($this);

    $roomType = RoomType::factory()->create([
        'name' => 'Deluxe',
        'capacity' => 2,
        'price_per_night' => '25000.00',
    ]);

    $this->get(route('admin.rooms.create'))
        ->assertOk()
        ->assertSee('Deluxe');

    $this->post(route('admin.rooms.store'), [
        'room_type_id' => $roomType->id,
        'room_number' => '101',
        'floor' => 1,
        'capacity' => 20,
        'price_per_night_override' => null,
        'description' => 'Quarto com varanda',
    ])
        ->assertRedirect(route('admin.rooms.index'))
        ->assertSessionHas('success', 'Quarto cadastrado com sucesso.');

    $room = Room::query()->with('roomType')->firstOrFail();

    expect($room->room_code)->toBe('QRT-001')
        ->and($room->room_type_id)->toBe($roomType->id)
        ->and($room->roomType->name)->toBe('Deluxe')
        ->and($room->capacity)->toBe(2)
        ->and($room->effective_price)->toBe('25000.00')
        ->and($room->status)->toBe(RoomStatus::Available)
        ->and($room->description)->toBe('Quarto com varanda');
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
        'room_type_id' => $room->room_type_id,
        'room_code' => $room->room_code,
        'room_number' => 'duplicate-code',
        'floor' => 0,
        'status' => RoomStatus::Available->value,
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);

    expect(fn () => Room::query()->create([
        'room_type_id' => $room->room_type_id,
        'room_number' => $room->room_number,
        'floor' => 0,
        'status' => RoomStatus::Available,
    ]))->toThrow(QueryException::class);
});

test('room images are stored on the public disk and invalid uploads are rejected', function () {
    authenticateAsAdmin($this);

    Storage::fake('public');
    $roomType = RoomType::factory()->create();

    $this->post(route('admin.rooms.store'), [
        'room_type_id' => $roomType->id,
        'room_number' => '401',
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
            'room_type_id' => $roomType->id,
            'room_number' => '402',
            'floor' => 4,
            'image' => UploadedFile::fake()->create('room.txt', 10, 'text/plain'),
        ])
        ->assertRedirect(route('admin.rooms.create'))
        ->assertInvalid(['image']);
});

test('editing a room updates its type override and preserves its code', function () {
    authenticateAsAdmin($this);

    $suite = RoomType::factory()->create([
        'name' => 'Suite',
        'capacity' => 4,
        'price_per_night' => '50000.00',
    ]);
    $room = Room::factory()->create([
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);
    $code = $room->room_code;

    $this->put(route('admin.rooms.update', $room), [
        'room_type_id' => $suite->id,
        'room_number' => $room->room_number,
        'floor' => 3,
        'capacity' => 1,
        'price_per_night_override' => '60000.00',
        'status' => RoomStatus::Reserved->value,
    ])
        ->assertRedirect(route('admin.rooms.show', $room))
        ->assertSessionHas('success');

    $fresh = $room->fresh('roomType');

    expect($fresh->room_code)->toBe($code)
        ->and($fresh->room_type_id)->toBe($suite->id)
        ->and($fresh->capacity)->toBe(4)
        ->and($fresh->effective_price)->toBe('60000.00')
        ->and($fresh->status)->toBe(RoomStatus::Reserved);
});

test('room status can be changed and rooms can be deactivated without deleting', function () {
    authenticateAsAdmin($this);

    $room = Room::factory()->create();

    $this->patch(route('admin.rooms.status', $room), [
        'status' => RoomStatus::Maintenance->value,
    ])->assertRedirect(route('admin.rooms.index'));

    expect($room->fresh()->status)->toBe(RoomStatus::Maintenance);

    $this->patch(route('admin.rooms.deactivate', $room))
        ->assertRedirect(route('admin.rooms.index'));

    expect($room->fresh()->status)->toBe(RoomStatus::Inactive);
    $this->assertDatabaseHas('rooms', ['id' => $room->id]);
});

test('room reports download valid PDFs and filter by room type and status', function () {
    authenticateAsAdmin($this);

    $suite = RoomType::factory()->create(['name' => 'Suite']);
    $standard = RoomType::factory()->create(['name' => 'Standard']);

    $matchingRoom = Room::factory()->create([
        'room_type_id' => $suite->id,
        'room_number' => '701',
        'status' => RoomStatus::Available,
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);
    Room::factory()->create([
        'room_type_id' => $standard->id,
        'status' => RoomStatus::Available,
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);

    $response = $this->get(route('admin.rooms.report'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition', 'attachment; filename=relatorio-quartos.pdf');

    expect(substr($response->getContent(), 0, 5))->toBe('%PDF-');

    $pdf = Mockery::mock(DomPdfDocument::class);
    $pdf->shouldReceive('setPaper')->once()->with('a4', 'landscape')->andReturnSelf();
    $pdf->shouldReceive('download')
        ->once()
        ->with('relatorio-quartos.pdf')
        ->andReturn(response('PDF', 200, ['Content-Type' => 'application/pdf']));
    Pdf::shouldReceive('loadView')
        ->once()
        ->with('admin.room.report.index', Mockery::on(function (array $data) use ($matchingRoom): bool {
            return $data['rooms']->modelKeys() === [$matchingRoom->id];
        }))
        ->andReturn($pdf);

    $this->get(route('admin.rooms.report', [
        'room_type_id' => $suite->id,
        'status' => RoomStatus::Available->value,
        'start_date' => '2026-10-12',
        'end_date' => '2026-10-12',
    ]))->assertOk();
});

test('a room type with associated rooms cannot be deleted', function () {
    authenticateAsAdmin($this);

    $roomType = RoomType::factory()->create();
    Room::factory()->create(['room_type_id' => $roomType->id]);

    $this->delete(route('admin.room-types.destroy', $roomType))
        ->assertSessionHas('error', 'Não é possível eliminar um tipo de quarto que possui quartos associados.');

    $this->assertDatabaseHas('room_types', ['id' => $roomType->id]);
});
