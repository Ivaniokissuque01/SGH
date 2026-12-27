<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('login is available and logout redirects guests to the login page', function () {
    $this->get('/login')->assertOk();
    $this->post('/login', [])->assertRedirect('/login')->assertSessionHasErrors(['email', 'password']);
    $this->post('/logout')->assertRedirect('/login');
});
