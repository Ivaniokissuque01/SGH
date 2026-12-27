<?php

use App\Enums\EntityStatus;
use App\Models\Employee;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('renders account forms without exposing legacy access profiles', function () {
    authenticateAsAdmin($this);
    $employee = Employee::factory()->create(['name' => 'Ana Silva']);
    $availableEmployee = Employee::factory()->create(['name' => 'Maria Pedro']);
    $legacyProfile = Profile::factory()->create(['name' => 'Perfil legado']);
    $user = User::factory()->for($employee)->create(['profile_id' => $legacyProfile->id]);

    $this->get(route('admin.users.create'))
        ->assertOk()
        ->assertSee('Criar conta de acesso')
        ->assertSee($availableEmployee->name)
        ->assertDontSee($employee->name)
        ->assertDontSee('Perfil de acesso');

    $this->get(route('admin.users.edit', $user))
        ->assertOk()
        ->assertSee($user->email)
        ->assertDontSee('Perfil de acesso');

    $this->get(route('admin.users.index'))
        ->assertOk()
        ->assertDontSee($legacyProfile->name)
        ->assertDontSee('<th>Perfil</th>', false);
});

it('creates an optional employee-linked account with a one-time password and no access level', function () {
    authenticateAsAdmin($this);
    $employee = Employee::factory()->create(['name' => 'Ana Silva']);

    $this->post(route('admin.users.store'), [
        'employee_id' => $employee->id,
        'email' => ' ANA.SILVA@EXAMPLE.COM ',
    ])
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('temporary_password');

    $user = User::query()->where('email', 'ana.silva@example.com')->firstOrFail();
    $temporaryPassword = session('temporary_password');

    expect($user->employee_id)->toBe($employee->id)
        ->and($user->profile_id)->toBeNull()
        ->and($user->password_change_required)->toBeTrue()
        ->and($user->is_active)->toBeTrue();

    expect($temporaryPassword)->toBeString()->not->toBeEmpty();
    expect(Hash::check($temporaryPassword, $user->password))->toBeTrue();
});

it('updates a linked account without changing its legacy profile', function () {
    authenticateAsAdmin($this);
    $legacyProfile = Profile::factory()->create();
    $otherProfile = Profile::factory()->create();
    $user = User::factory()->create([
        'name' => 'Conta Antiga',
        'profile_id' => $legacyProfile->id,
    ]);
    $employee = Employee::factory()->create(['name' => 'Ana Silva']);

    $this->put(route('admin.users.update', $user), [
        'employee_id' => $employee->id,
        'profile_id' => $otherProfile->id,
        'email' => ' ANA.SILVA@EXAMPLE.COM ',
    ])
        ->assertRedirect(route('admin.users.index'))
        ->assertSessionHas('success', 'Conta de acesso actualizada.');

    expect($user->fresh()->email)->toBe('ana.silva@example.com')
        ->and($user->fresh()->employee_id)->toBe($employee->id)
        ->and($user->fresh()->profile_id)->toBe($legacyProfile->id)
        ->and($user->fresh()->name)->toBeNull();
});

it('rejects a second access account for the same employee', function () {
    authenticateAsAdmin($this);
    $employee = Employee::factory()->create();
    User::factory()->for($employee)->create();

    $this->from(route('admin.users.create'))
        ->post(route('admin.users.store'), [
            'employee_id' => $employee->id,
            'email' => 'duplicate@example.com',
        ])
        ->assertRedirect(route('admin.users.create'))
        ->assertSessionHasErrors('employee_id');

    $this->assertDatabaseCount('users', 2);
});

it('sets a temporary password and requires it to be changed when an account password is reset', function () {
    authenticateAsAdmin($this);
    $user = User::factory()->create();

    $this->patch(route('admin.users.reset-password', $user))
        ->assertRedirect()
        ->assertSessionHas('temporary_password');

    expect($user->fresh()->password_change_required)->toBeTrue()
        ->and(Hash::check('password', $user->fresh()->password))->toBeFalse();
});

it('does not activate an account linked to an inactive employee', function () {
    authenticateAsAdmin($this);
    $employee = Employee::factory()->create(['status' => EntityStatus::Inactive]);
    $user = User::factory()->for($employee)->create(['is_active' => false]);

    $this->patch(route('admin.users.toggle-status', $user))
        ->assertRedirect()
        ->assertSessionHas('error', 'Reactive primeiro o funcionário antes de activar a conta de acesso.');

    expect($user->fresh()->is_active)->toBeFalse();
});

it('can deactivate an account regardless of its legacy administrator profile', function () {
    authenticateAsAdmin($this);
    $legacyAdminProfile = Profile::factory()->create(['slug' => 'administrador']);
    $user = User::factory()->create(['profile_id' => $legacyAdminProfile->id]);

    $this->patch(route('admin.users.toggle-status', $user))
        ->assertRedirect()
        ->assertSessionHas('success', 'Estado da conta de acesso alterado.');

    expect($user->fresh()->is_active)->toBeFalse();
});
