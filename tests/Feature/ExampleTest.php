<?php

use App\Models\User;

test('the application root redirects to the admin dashboard', function () {
    $response = $this->get('/');

    $response->assertRedirect('/admin/dashboard');
});

test('the admin dashboard renders successfully', function () {
    $this->actingAs(User::factory()->admin()->make());

    $response = $this->get('/admin/dashboard');

    $response->assertStatus(200);
    $response->assertSee('Quartos populares');
    $response->assertSee('—');
    $response->assertSee('Clientes');
    $response->assertSee('Quartos');
    $response->assertSee('Tipos de Quarto');
    $response->assertSee('Listar tipos de quarto');
    $response->assertSee('Cadastrar tipo de quarto');
});

test('the dashboard displays the metrics supplied by the view data', function () {
    $this->actingAs(User::factory()->admin()->make());

    $this->view('admin.dashboard.index', [
        'dashboardData' => [
            'totalIncome' => '125 000 Kz',
            'newGuestsChange' => '+3%',
            'newGuests' => 812,
            'totalRooms' => 42,
            'checkIns' => 12,
            'checkOuts' => 9,
            'availableRooms' => 30,
            'occupiedRooms' => 12,
            'visitors' => 125,
            'newGuestsSeries' => [2, 3],
            'guestActivity' => [
                'month' => [
                    'checkIns' => [10, 12],
                    'checkOuts' => [8, 9],
                ],
            ],
        ],
    ])
        ->assertSee('125 000 Kz')
        ->assertSee('+3%')
        ->assertSee('>812</h3>', false)
        ->assertSee('42')
        ->assertSee('"newGuestsSeries":[2,3]', false)
        ->assertSee('"checkIns":[10,12]', false);
});
