<?php

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('admin panel routes redirect guests to the login page', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    $this->get(route('admin.employees.index'))->assertRedirect(route('login'));
    $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    $this->post(route('admin.employees.store'), [])->assertRedirect(route('login'));
});

test('all active users have the same access regardless of their legacy profile', function () {
    $profileWithoutPermissions = Profile::factory()->create(['name' => 'Legacy']);
    $user = User::factory()->create(['profile_id' => $profileWithoutPermissions->id]);
    $this->actingAs($user);

    $this->get(route('admin.dashboard'))->assertOk();
    $this->get(route('admin.rooms.index'))->assertOk();
    $this->get(route('admin.room-types.index'))->assertOk();
    $this->get(route('admin.payments.index'))->assertOk();
    $this->get(route('admin.guests.index'))->assertOk();
    $this->get(route('admin.employees.index'))->assertOk();
    $this->get(route('admin.users.index'))->assertOk();
    $this->get(route('admin.settings.index'))->assertOk();
});

test('profile and payment method management are no longer available in the admin routes', function () {
    authenticateAsAdmin($this);

    $this->get('/admin/profiles')->assertNotFound();
    $this->get('/admin/profiles/report')->assertNotFound();
    $this->get('/admin/payment-methods')->assertNotFound();
    $this->get('/admin/payment-methods/report')->assertNotFound();
});

test('the initial access account can be created with hidden password prompts', function () {
    $this->artisan('users:create-admin')
        ->expectsQuestion('Nome do primeiro utilizador', 'Utilizador SGH')
        ->expectsQuestion('E-mail da primeira conta', 'user@example.com')
        ->expectsQuestion('Palavra-passe (mínimo 12 caracteres)', 'palavra-passe-de-teste-123')
        ->expectsQuestion('Confirme a palavra-passe', 'palavra-passe-de-teste-123')
        ->expectsOutput('Conta de acesso criada com sucesso.')
        ->assertExitCode(0);

    $user = User::query()->where('email', 'user@example.com')->firstOrFail();

    expect($user->name)->toBe('Utilizador SGH')
        ->and($user->profile_id)->toBeNull()
        ->and($user->hasPermission('rooms.manage'))->toBeTrue()
        ->and(Hash::check('palavra-passe-de-teste-123', $user->password))->toBeTrue();
});

test('initial account creation rejects mismatched passwords without creating an account', function () {
    $this->artisan('users:create-admin')
        ->expectsQuestion('Nome do primeiro utilizador', 'Utilizador SGH')
        ->expectsQuestion('E-mail da primeira conta', 'user@example.com')
        ->expectsQuestion('Palavra-passe (mínimo 12 caracteres)', 'palavra-passe-de-teste-123')
        ->expectsQuestion('Confirme a palavra-passe', 'outra-palavra-passe-123')
        ->expectsOutput('As palavras-passe devem coincidir.')
        ->assertExitCode(1);

    $this->assertDatabaseCount('users', 0);
});
