<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the login form renders Kamr branding and local assets', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Entrar na conta')
        ->assertSee('E-mail')
        ->assertSee('Palavra-passe')
        ->assertSee('Lembrar-me')
        ->assertSee('name="email"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="remember"', false)
        ->assertSee(asset('assest/css/style.css'))
        ->assertSee(asset('assest/vendor/jquery-nice-select/css/nice-select.css'))
        ->assertSee(asset('assest/images/favicon.png'))
        ->assertSee(asset('assest/vendor/global/global.min.js'))
        ->assertSee('<svg', false)
        ->assertDontSee('hello@example.com')
        ->assertDontSee('https://kamr-html.vercel.app');
});

test('login validates required email and password with Portuguese messages', function () {
    $this->from(route('login'))
        ->post(route('login.store'), [])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors([
            'email' => 'Introduza o seu endereço de e-mail.',
            'password' => 'Introduza a sua palavra-passe.',
        ]);
});

test('an administrator can log in and be remembered', function () {
    $admin = User::factory()->admin()->create([
        'password' => 'uma-palavra-passe-forte-123',
        'remember_token' => null,
    ]);

    $this->post(route('login.store'), [
        'email' => strtoupper($admin->email),
        'password' => 'uma-palavra-passe-forte-123',
        'remember' => '1',
    ])
        ->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
    expect($admin->fresh()->getRememberToken())->not->toBeNull();
});

test('invalid credentials return a Portuguese error without authenticating', function () {
    $admin = User::factory()->admin()->create([
        'password' => 'uma-palavra-passe-forte-123',
    ]);

    $this->from(route('login'))
        ->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'incorrecta',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors([
            'email' => 'As credenciais introduzidas são inválidas ou não têm acesso de administrador.',
        ]);

    $this->assertGuest();
});

test('a valid non-admin account cannot authenticate to the admin panel', function () {
    $user = User::factory()->create([
        'password' => 'uma-palavra-passe-forte-123',
    ]);

    $this->from(route('login'))
        ->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'uma-palavra-passe-forte-123',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('an administrator is sent to the dashboard when reopening the login page', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->get(route('login'))
        ->assertRedirect(route('admin.dashboard'));
});

test('an administrator can log out through the post route', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});
