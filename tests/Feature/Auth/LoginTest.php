<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('authentication routes are disabled while authentication is not required', function () {
    $this->get('/login')->assertNotFound();
    $this->post('/login', [])->assertNotFound();
    $this->post('/logout')->assertNotFound();
});
