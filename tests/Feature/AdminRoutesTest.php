<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('guests cannot access admin pages or actions', function () {
    $this->get(route('admin.dashboard'))
        ->assertRedirect(route('login'));

    $this->get(route('admin.clients.index'))
        ->assertRedirect(route('login'));

    $this->post(route('admin.clients.store'), [
        'name' => 'Cliente não autorizado',
        'email' => 'nao-autorizado@example.com',
        'status' => 'active',
    ])
        ->assertRedirect(route('login'));

    $this->assertDatabaseCount('clients', 0);

    $this->get(route('admin.clients.report'))
        ->assertRedirect(route('login'));

    $this->get(route('admin.rooms.index'))
        ->assertRedirect(route('login'));

    $this->get(route('admin.rooms.report'))
        ->assertRedirect(route('login'));

    $this->get(route('admin.room-types.index'))
        ->assertRedirect(route('login'));

    $this->get(route('admin.profiles.index'))
        ->assertRedirect(route('login'));

    $this->get(route('admin.payment-methods.index'))
        ->assertRedirect(route('login'));

    $this->get(route('admin.guests.index'))
        ->assertRedirect(route('login'));
});

test('authenticated non-admin users cannot access the admin panel', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

test('an existing user can be promoted to administrator from the console', function () {
    $user = User::factory()->create();

    $this->artisan('users:promote-admin', ['email' => $user->email])
        ->assertExitCode(0);

    expect($user->fresh()->isAdmin())->toBeTrue();
});

test('the administrator promotion command fails for an unknown email', function () {
    $this->artisan('users:promote-admin', ['email' => 'unknown@example.com'])
        ->assertExitCode(1);
});

test('a new administrator can be created with hidden password prompts', function () {
    $this->artisan('users:create-admin')
        ->expectsQuestion('Nome do administrador', 'Admin SGH')
        ->expectsQuestion('E-mail do administrador', 'admin@example.com')
        ->expectsQuestion('Palavra-passe (mínimo 12 caracteres)', 'palavra-passe-de-teste-123')
        ->expectsQuestion('Confirme a palavra-passe', 'palavra-passe-de-teste-123')
        ->assertExitCode(0);

    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();

    expect($admin->name)->toBe('Admin SGH')
        ->and($admin->isAdmin())->toBeTrue()
        ->and(Hash::check('palavra-passe-de-teste-123', $admin->password))->toBeTrue();
});

test('admin creation rejects mismatched passwords without creating an account', function () {
    $this->artisan('users:create-admin')
        ->expectsQuestion('Nome do administrador', 'Admin SGH')
        ->expectsQuestion('E-mail do administrador', 'admin@example.com')
        ->expectsQuestion('Palavra-passe (mínimo 12 caracteres)', 'palavra-passe-de-teste-123')
        ->expectsQuestion('Confirme a palavra-passe', 'outra-palavra-passe-123')
        ->expectsOutput('As palavras-passe devem coincidir.')
        ->assertExitCode(1);

    $this->assertDatabaseCount('users', 0);
});
