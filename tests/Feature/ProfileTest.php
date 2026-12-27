<?php

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('access-level links and profile fields are absent from account and settings screens', function () {
    authenticateAsAdmin($this);
    $legacyProfile = Profile::factory()->create(['name' => 'Legacy']);
    $user = User::factory()->create(['profile_id' => $legacyProfile->id]);

    $this->get(route('admin.settings.index'))
        ->assertOk()
        ->assertDontSee('Perfis de Acesso')
        ->assertDontSee('Gerir Perfis');

    $this->get(route('admin.users.index'))
        ->assertOk()
        ->assertDontSee('Perfil')
        ->assertDontSee($legacyProfile->name);

    $this->get(route('admin.users.create'))
        ->assertOk()
        ->assertDontSee('Perfil de acesso');

    $this->get(route('admin.users.edit', $user))
        ->assertOk()
        ->assertDontSee('Perfil de acesso');
});
