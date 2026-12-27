<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('admin panel routes are accessible without authentication', function () {
    $this->get(route('admin.dashboard'))->assertOk();
    $this->get(route('admin.rooms.index'))->assertOk();
    $this->get(route('admin.room-types.index'))->assertOk();
    $this->get(route('admin.profiles.index'))->assertOk();
    $this->get(route('admin.payment-methods.index'))->assertOk();
    $this->get(route('admin.guests.index'))->assertOk();
    $this->get(route('admin.employees.index'))->assertOk();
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
