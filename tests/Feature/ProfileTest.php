<?php

use App\Models\Permission;
use App\Models\Profile;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\ProfileSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('profiles can be created with permissions via profile_permissions pivot', function () {
    $this->seed(ProfileSeeder::class);
    $this->seed(PermissionSeeder::class);

    $permissions = Permission::query()->take(2)->pluck('id')->all();

    $this->post(route('admin.profiles.store'), [
        'name' => 'Auditor Financeiro',
        'description' => 'Consulta relatórios e pagamentos.',
        'permissions' => $permissions,
    ])
        ->assertRedirect(route('admin.profiles.index'))
        ->assertSessionHas('success', 'Perfil cadastrado com sucesso.');

    $profile = Profile::query()->where('name', 'Auditor Financeiro')->firstOrFail();

    expect($profile->slug)->toBe('auditor-financeiro')
        ->and($profile->permissions->pluck('id')->sort()->values()->all())->toBe(collect($permissions)->sort()->values()->all());
});

test('system profiles cannot be deleted', function () {
    $this->seed(ProfileSeeder::class);

    $admin = Profile::query()->where('slug', 'administrador')->firstOrFail();

    $this->delete(route('admin.profiles.destroy', $admin))
        ->assertSessionHas('error', 'Não é possível eliminar um perfil base do sistema.');

    $this->assertDatabaseHas('profiles', ['id' => $admin->id]);
});

test('profile seeder and permission seeder are idempotent', function () {
    $this->seed(ProfileSeeder::class);
    $this->seed(PermissionSeeder::class);
    $this->seed(ProfileSeeder::class);
    $this->seed(PermissionSeeder::class);

    expect(Profile::query()->count())->toBe(4)
        ->and(Permission::query()->count())->toBeGreaterThan(10)
        ->and(Profile::query()->where('slug', 'administrador')->firstOrFail()->permissions()->count())
        ->toBe(Permission::query()->count());
});

test('profile report downloads a valid PDF', function () {
    Profile::factory()->create(['name' => 'Recepcionista']);

    $response = $this->get(route('admin.profiles.report'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition', 'attachment; filename=relatorio-perfis.pdf');

    expect(substr($response->getContent(), 0, 5))->toBe('%PDF-');
});
