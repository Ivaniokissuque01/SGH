<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('rejects an array search on the room type list', function () {
    $response = $this->get(route('admin.room-types.index', [
        'search' => ['suite'],
    ]));

    $response->assertSessionHasErrors('search');
});

it('rejects an array search on the room type report', function () {
    $response = $this->get(route('admin.room-types.report', [
        'search' => ['suite'],
    ]));

    $response->assertSessionHasErrors('search');
});
