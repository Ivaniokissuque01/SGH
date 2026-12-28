<?php

use App\Enums\RoomStatus;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the application root redirects to the admin dashboard', function () {
    $response = $this->get('/');

    $response->assertRedirect('/admin/dashboard');
});

test('the admin dashboard renders successfully', function () {
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get('/admin/dashboard');

    $response->assertStatus(200);
    $response->assertSee('Quartos com mais reservas');
    $response->assertSee('—');
    $response->assertSee('Clientes');
    $response->assertSee('Quartos');
    $response->assertSee('Tipos de Quarto');
    $response->assertSee('Listar tipos de quarto');
    $response->assertSee('Cadastrar tipo de quarto');
});

test('the dashboard calculates occupancy for each room category', function () {
    $this->actingAs(User::factory()->admin()->create());
    $roomType = RoomType::factory()->create(['name' => 'Suite Dinâmica']);
    Room::factory()->for($roomType)->create([
        'room_number' => '301',
        'status' => RoomStatus::Occupied,
    ]);
    Room::factory()->for($roomType)->create([
        'room_number' => '302',
        'status' => RoomStatus::Available,
    ]);

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Suite Dinâmica')
        ->assertSee('1/2 (50%)')
        ->assertSee('1 / 2 quartos');
});
