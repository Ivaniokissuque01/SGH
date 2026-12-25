<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the Hotel Miradouro Liquid Glass dashboard renders KPIs, navigation and command palette', function () {
    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Hotel Miradouro')
        ->assertSee('Painel Principal')
        ->assertSee('Taxa de Ocupação')
        ->assertSee('Quartos Disponíveis')
        ->assertSee('Check-ins / Check-outs do Dia')
        ->assertSee('Receita Mensal (Kz)')
        ->assertSee('Movimentos do Dia')
        ->assertSee('Ctrl+K')
        ->assertSee('+ Nova Reserva')
        ->assertSee('assest/css/liquid-glass.css')
        ->assertSee('assest/js/liquid-glass.js');
});

test('all Hotel Miradouro operational views render with Portuguese Angola copy and Kz formatting', function () {
    $this->get(route('admin.reservations.index'))
        ->assertOk()
        ->assertSee('Gestão de Reservas')
        ->assertSee('+ Nova Reserva');

    $this->get(route('admin.checkin.index'))
        ->assertOk()
        ->assertSee('Chegadas de Hoje')
        ->assertSee('Partidas de Hoje');

    $this->get(route('admin.services.index'))
        ->assertOk()
        ->assertSee('Serviços & Consumos')
        ->assertSee('Kz');

    $this->get(route('admin.payments.index'))
        ->assertOk()
        ->assertSee('Pagamentos & Facturas')
        ->assertSee('Multicaixa Express')
        ->assertSee('Kz');

    $this->get(route('admin.reports.index'))
        ->assertOk()
        ->assertSee('Centro de Relatórios');

    $this->get(route('admin.settings.index'))
        ->assertOk()
        ->assertSee('Definições da Unidade')
        ->assertSee('Hotel Miradouro')
        ->assertSee('Kz (AOA)');
});
