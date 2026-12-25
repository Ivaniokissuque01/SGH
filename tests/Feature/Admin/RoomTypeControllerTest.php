<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('rejects an array search on the room type list', function () {
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get(route('admin.room-types.index', [
        'search' => ['suite'],
    ]));

    $response->assertSessionHasErrors('search');
});

it('rejects an array name filter on the room type report', function () {
    $this->actingAs(User::factory()->admin()->create());

    $response = $this->get(route('admin.room-types.report', [
        'name' => ['suite'],
    ]));

    $response->assertSessionHasErrors('name');
});
