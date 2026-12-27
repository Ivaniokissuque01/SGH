<?php

use App\Enums\DocumentType;
use App\Enums\EntityStatus;
use App\Enums\GuestType;
use App\Models\Guest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;

uses(RefreshDatabase::class);

test('individual guests can be registered and receive a guest code', function () {
    authenticateAsAdmin($this);

    $this->post(route('admin.guests.store'), [
        'type' => GuestType::Individual->value,
        'name' => 'Ana Paula Manuel',
        'document_type' => DocumentType::Bi->value,
        'document_number' => '004512389LA042',
        'phone' => '+244 923 456 789',
        'email' => 'ana.manuel@example.com',
        'birth_date' => '1992-05-14',
        'nationality' => 'Angolana',
        'status' => EntityStatus::Active->value,
    ])
        ->assertRedirect(route('admin.guests.index'))
        ->assertSessionHas('success', 'Hóspede cadastrado com sucesso.');

    $guest = Guest::query()->firstOrFail();

    expect($guest->guest_code)->toBe('HSP-0001')
        ->and($guest->type)->toBe(GuestType::Individual)
        ->and($guest->document_type)->toBe(DocumentType::Bi)
        ->and($guest->status)->toBe(EntityStatus::Active);
});

test('corporate clients are stored in the unified guests table and require company name and tax id', function () {
    authenticateAsAdmin($this);

    $this->from(route('admin.guests.create'))
        ->post(route('admin.guests.store'), [
            'type' => GuestType::Corporate->value,
            'name' => 'Contacto Empresarial',
            'phone' => '+244 923 000 000',
            'status' => EntityStatus::Active->value,
        ])
        ->assertRedirect(route('admin.guests.create'))
        ->assertSessionHasErrors(['company_name', 'tax_id']);

    $this->post(route('admin.guests.store'), [
        'type' => GuestType::Corporate->value,
        'name' => 'Carlos Mendes',
        'company_name' => 'Sonangol Viagens Lda',
        'tax_id' => '5417099988',
        'phone' => '+244 222 111 222',
        'address' => 'Luanda, Angola',
        'status' => EntityStatus::Active->value,
    ])->assertRedirect(route('admin.guests.index'));

    $guest = Guest::query()->firstOrFail();

    expect($guest->type)->toBe(GuestType::Corporate)
        ->and($guest->company_name)->toBe('Sonangol Viagens Lda')
        ->and($guest->tax_id)->toBe('5417099988');
});

test('guest reports download a valid PDF and validate date range', function () {
    authenticateAsAdmin($this);

    Guest::factory()->create([
        'name' => 'Beatriz Lopes',
        'document_type' => DocumentType::Bi,
        'nationality' => 'Angolana',
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);

    $response = $this->get(route('admin.guests.report', [
        'search' => 'Beatriz',
        'start_date' => '2026-10-12',
        'end_date' => '2026-10-12',
    ]))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf')
        ->assertHeader('content-disposition', 'attachment; filename=relatorio-hospedes.pdf');

    expect(substr($response->getContent(), 0, 5))->toBe('%PDF-');

    $this->from(route('admin.guests.index'))
        ->get(route('admin.guests.report', [
            'start_date' => '2026-10-15',
            'end_date' => '2026-10-12',
        ]))
        ->assertRedirect(route('admin.guests.index'))
        ->assertSessionHasErrors('end_date');
});
