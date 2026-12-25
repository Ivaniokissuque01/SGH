<?php

use App\Models\Profile;
use App\Models\User;
use Database\Seeders\ProfileSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('guests cannot access profile management', function () {
    $this->get(route('admin.profiles.index'))
        ->assertRedirect(route('login'));
});

test('non-admin users cannot access profile management', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.profiles.index'))
        ->assertForbidden();
});

test('profiles can be registered and listed', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('admin.profiles.create'))
        ->assertOk()
        ->assertSee('Nome do perfil')
        ->assertSee('Descrição (opcional)');

    $this->post(route('admin.profiles.store'), [
        'name' => 'Recepcionista',
        'description' => 'Responsável pelo atendimento na recepção.',
    ])
        ->assertRedirect(route('admin.profiles.index'))
        ->assertSessionHas('success', 'Perfil cadastrado com sucesso.');

    $profile = Profile::query()->firstOrFail();

    expect($profile->name)->toBe('Recepcionista')
        ->and($profile->description)->toBe('Responsável pelo atendimento na recepção.');

    $this->get(route('admin.profiles.index'))
        ->assertOk()
        ->assertSee('Recepcionista')
        ->assertSee('Responsável pelo atendimento na recepção.');
});

test('profile names are required and unique in validation and database', function () {
    $this->actingAs(User::factory()->admin()->create());
    $profile = Profile::factory()->create(['name' => 'Administrador']);

    $this->from(route('admin.profiles.create'))
        ->post(route('admin.profiles.store'), [])
        ->assertRedirect(route('admin.profiles.create'))
        ->assertSessionHasErrors(['name']);

    $this->from(route('admin.profiles.create'))
        ->post(route('admin.profiles.store'), [
            'name' => 'Administrador',
        ])
        ->assertRedirect(route('admin.profiles.create'))
        ->assertSessionHasErrors([
            'name' => 'Já existe um perfil com este nome.',
        ]);

    expect(fn () => DB::table('profiles')->insert([
        'name' => $profile->name,
        'description' => null,
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});

test('profile search and pagination work', function () {
    $this->actingAs(User::factory()->admin()->create());

    Profile::factory()->create([
        'name' => 'Gerente Geral',
        'description' => 'Coordena operações do hotel.',
    ]);
    Profile::factory()->create([
        'name' => 'Governança',
        'description' => 'Limpeza e preparação de quartos.',
    ]);

    $this->get(route('admin.profiles.index', ['search' => 'Gerente']))
        ->assertOk()
        ->assertSee('Gerente Geral')
        ->assertDontSee('Governança');

    Profile::factory()->create([
        'name' => 'Perfil Antigo',
        'created_at' => now()->subDay(),
    ]);
    Profile::factory()->count(10)->create();

    $this->get(route('admin.profiles.index'))
        ->assertOk()
        ->assertSee('A mostrar 1 a 10 de 13 perfis')
        ->assertDontSee('Perfil Antigo');

    $this->get(route('admin.profiles.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('Perfil Antigo');
});

test('a profile can be viewed edited and deleted', function () {
    $this->actingAs(User::factory()->admin()->create());
    $profile = Profile::factory()->create([
        'name' => 'Auditor',
        'description' => 'Descrição inicial.',
    ]);

    $this->get(route('admin.profiles.show', $profile))
        ->assertOk()
        ->assertSee('Auditor')
        ->assertSee('Descrição inicial.');

    $this->get(route('admin.profiles.edit', $profile))
        ->assertOk()
        ->assertSee('value="Auditor"', false);

    $this->put(route('admin.profiles.update', $profile), [
        'name' => 'Auditor',
        'description' => 'Descrição actualizada.',
    ])
        ->assertRedirect(route('admin.profiles.show', $profile))
        ->assertSessionHas('success', 'Perfil actualizado com sucesso.');

    expect($profile->fresh()->description)->toBe('Descrição actualizada.');

    $this->delete(route('admin.profiles.destroy', $profile))
        ->assertRedirect(route('admin.profiles.index'))
        ->assertSessionHas('success', 'Perfil eliminado com sucesso.');

    $this->assertDatabaseMissing('profiles', ['id' => $profile->id]);
});

test('profile reports filter records and reject inverted date ranges', function () {
    $this->actingAs(User::factory()->admin()->create());

    $matching = Profile::factory()->create([
        'name' => 'Recepcionista',
        'description' => 'Atendimento ao balcão.',
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);
    Profile::factory()->create([
        'name' => 'Recepcionista Antigo',
        'created_at' => Carbon::parse('2026-10-11 09:00:00'),
    ]);

    $this->get(route('admin.profiles.report', [
        'name' => 'Recepcionista',
        'start_date' => '2026-10-12',
        'end_date' => '2026-10-12',
    ]))
        ->assertOk()
        ->assertViewIs('admin.profiles.report')
        ->assertViewHas('profiles', fn ($profiles) => $profiles->modelKeys() === [$matching->id])
        ->assertViewHas('totalProfiles', 1)
        ->assertViewHas('profilesWithDescription', 1);

    $this->from(route('admin.profiles.index'))
        ->get(route('admin.profiles.report', [
            'start_date' => '2026-10-15',
            'end_date' => '2026-10-12',
        ]))
        ->assertRedirect(route('admin.profiles.index'))
        ->assertSessionHasErrors([
            'end_date' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);
});

test('profile seeder is idempotent and creates base profiles', function () {
    $this->seed(ProfileSeeder::class);
    $this->seed(ProfileSeeder::class);

    expect(Profile::query()->count())->toBe(4)
        ->and(Profile::query()->where('name', 'Administrador')->exists())->toBeTrue();
});
