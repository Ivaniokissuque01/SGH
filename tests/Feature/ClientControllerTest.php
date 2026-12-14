<?php

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the client index renders all status groups', function () {
    Client::factory()->create(['status' => 'active', 'name' => 'Cliente Ativo']);
    Client::factory()->create(['status' => 'inactive', 'name' => 'Cliente Inativo']);

    $this->get(route('admin.clients.index'))
        ->assertOk()
        ->assertSee('Cliente Ativo')
        ->assertSee('Cliente Inativo')
        ->assertSee('Adicionar cliente');
});

test('a client can be created', function () {
    $this->get(route('admin.clients.create'))
        ->assertOk();

    $this->post(route('admin.clients.store'), [
        'name' => 'Maria Silva',
        'email' => 'maria@example.com',
        'phone' => '+244 923 000 000',
        'status' => 'active',
    ])
        ->assertRedirect(route('admin.clients.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('clients', [
        'name' => 'Maria Silva',
        'email' => 'maria@example.com',
        'phone' => '+244 923 000 000',
        'status' => 'active',
    ]);
});

test('client creation rejects missing required fields', function () {
    $this->from(route('admin.clients.create'))
        ->post(route('admin.clients.store'), [])
        ->assertRedirect(route('admin.clients.create'))
        ->assertInvalid(['name', 'email', 'status']);

    expect(Client::count())->toBe(0);
});

test('a client can be updated', function () {
    $client = Client::factory()->create([
        'name' => 'Nome antigo',
        'email' => 'old@example.com',
    ]);

    $this->get(route('admin.clients.edit', $client))
        ->assertOk()
        ->assertSee('Nome antigo')
        ->assertSee('old@example.com');

    $this->put(route('admin.clients.update', $client), [
        'name' => 'Nome novo',
        'email' => 'new@example.com',
        'phone' => '+244 912 111 222',
        'status' => 'inactive',
    ])
        ->assertRedirect(route('admin.clients.index'))
        ->assertSessionHas('success');

    expect($client->fresh()->only(['name', 'email', 'phone', 'status']))->toBe([
        'name' => 'Nome novo',
        'email' => 'new@example.com',
        'phone' => '+244 912 111 222',
        'status' => 'inactive',
    ]);
});

test('a client can be deleted', function () {
    $client = Client::factory()->create();

    $this->delete(route('admin.clients.destroy', $client))
        ->assertRedirect(route('admin.clients.index'))
        ->assertSessionHas('success');

    $this->assertModelMissing($client);
});
