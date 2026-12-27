<?php

use App\Enums\EntityStatus;
use App\Models\Employee;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('logs in an active account with a normalized email and records the login time', function () {
    $user = User::factory()->admin()->create(['email' => 'staff@example.com']);

    $this->post(route('login.store'), [
        'email' => ' STAFF@EXAMPLE.COM ',
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->last_login_at)->not->toBeNull();
});

it('logs every active user into the common dashboard regardless of legacy profile', function () {
    $profile = Profile::factory()->create();
    $user = User::factory()->for($profile)->create(['email' => 'employee.manager@example.com']);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->get(route('admin.dashboard'))->assertOk();
    $this->get(route('admin.employees.index'))->assertOk();
});

it('returns every user to the common dashboard after changing their first-login password', function () {
    $profile = Profile::factory()->create();
    $user = User::factory()->for($profile)->create([
        'email' => 'temporary.employee@example.com',
        'password_change_required' => true,
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->get(route('admin.dashboard'))
        ->assertRedirect(route('password.first-login.edit'));

    $this->put(route('password.first-login.update'), [
        'current_password' => 'password',
        'password' => 'new-secure-password-123',
        'password_confirmation' => 'new-secure-password-123',
    ])->assertRedirect(route('admin.dashboard'));

    $this->get(route('admin.dashboard'))->assertOk();
});

it('rejects inactive accounts with a generic credential message', function () {
    $user = User::factory()->admin()->create([
        'email' => 'inactive@example.com',
        'is_active' => false,
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertSessionHasErrors([
            'email' => 'As credenciais introduzidas são inválidas ou a conta está inactiva.',
        ]);

    $this->assertGuest();
});

it('blocks login for an inactive linked employee', function () {
    $employee = Employee::factory()->create(['status' => EntityStatus::Inactive]);
    $user = User::factory()->for($employee)->create(['email' => 'inactive.employee@example.com']);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertSessionHasErrors([
            'email' => 'As credenciais introduzidas são inválidas ou a conta está inactiva.',
        ]);

    $this->assertGuest();
});

it('rate limits repeated login attempts by email and address', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post(route('login.store'), [
            'email' => 'blocked@example.com',
            'password' => 'incorrect',
        ])->assertSessionHasErrors('email');
    }

    $this->post(route('login.store'), [
        'email' => ' blocked@example.com ',
        'password' => 'incorrect',
    ])->assertTooManyRequests();
});

it('forces a new password before allowing access to the admin panel', function () {
    $user = User::factory()->admin()->create([
        'email' => 'temporary@example.com',
        'password_change_required' => true,
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->get(route('admin.dashboard'))->assertRedirect(route('password.first-login.edit'));
    $this->get(route('password.first-login.edit'))->assertOk();

    $this->put(route('password.first-login.update'), [
        'current_password' => 'password',
        'password' => 'new-secure-password-123',
        'password_confirmation' => 'new-secure-password-123',
    ])->assertRedirect(route('admin.dashboard'));

    expect(Hash::check('new-secure-password-123', $user->fresh()->password))->toBeTrue()
        ->and($user->fresh()->password_change_required)->toBeFalse();

    $this->get(route('admin.dashboard'))->assertOk();
});
