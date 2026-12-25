<?php

use App\Models\Guest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('guests cannot access guest management', function () {
    $this->get(route('admin.guests.index'))
        ->assertRedirect(route('login'));
});

test('non-admin users cannot access guest management', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.guests.index'))
        ->assertForbidden();
});

test('guests can be registered and listed', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('admin.guests.create'))
        ->assertOk()
        ->assertSee('Nome completo')
        ->assertSee('Tipo de documento')
        ->assertSee('Número do documento')
        ->assertSee('Data de nascimento')
        ->assertSee('Nacionalidade');

    $this->post(route('admin.guests.store'), [
        'name' => 'Ana Paula Manuel',
        'document_type' => Guest::DOCUMENT_BI,
        'document_number' => '004512389LA042',
        'phone' => '+244 923 456 789',
        'email' => 'ana.manuel@example.com',
        'birth_date' => '1992-05-14',
        'nationality' => 'Angolana',
    ])
        ->assertRedirect(route('admin.guests.index'))
        ->assertSessionHas('success', 'Hóspede cadastrado com sucesso.');

    $guest = Guest::query()->firstOrFail();

    expect($guest->name)->toBe('Ana Paula Manuel')
        ->and($guest->document_type)->toBe(Guest::DOCUMENT_BI)
        ->and($guest->document_number)->toBe('004512389LA042')
        ->and($guest->phone)->toBe('+244 923 456 789')
        ->and($guest->email)->toBe('ana.manuel@example.com')
        ->and($guest->birth_date->format('Y-m-d'))->toBe('1992-05-14')
        ->and($guest->nationality)->toBe('Angolana');

    $this->get(route('admin.guests.index'))
        ->assertOk()
        ->assertSee('Ana Paula Manuel')
        ->assertSee('004512389LA042')
        ->assertSee('14/05/1992');
});

test('guest document number and email are unique and birth date cannot be in the future', function () {
    $this->actingAs(User::factory()->admin()->create());
    $existing = Guest::factory()->create([
        'document_number' => '009998887LA041',
        'email' => 'hospede@example.com',
    ]);

    $this->from(route('admin.guests.create'))
        ->post(route('admin.guests.store'), [])
        ->assertRedirect(route('admin.guests.create'))
        ->assertSessionHasErrors([
            'name',
            'document_type',
            'document_number',
            'phone',
            'email',
            'birth_date',
            'nationality',
        ]);

    $this->from(route('admin.guests.create'))
        ->post(route('admin.guests.store'), [
            'name' => 'Outro Hóspede',
            'document_type' => Guest::DOCUMENT_BI,
            'document_number' => $existing->document_number,
            'phone' => '+244 912 000 111',
            'email' => $existing->email,
            'birth_date' => now()->addDay()->format('Y-m-d'),
            'nationality' => 'Angolana',
        ])
        ->assertRedirect(route('admin.guests.create'))
        ->assertSessionHasErrors([
            'document_number' => 'Já existe um hóspede registado com este documento.',
            'email' => 'Já existe um hóspede registado com este e-mail.',
            'birth_date' => 'A data de nascimento não pode ser futura.',
        ]);

    expect(fn () => DB::table('guests')->insert([
        'name' => 'Duplicado DB',
        'document_type' => Guest::DOCUMENT_BI,
        'document_number' => $existing->document_number,
        'phone' => '+244 911 222 333',
        'email' => 'unico@example.com',
        'birth_date' => '1990-01-01',
        'nationality' => 'Angolana',
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);

    expect(fn () => DB::table('guests')->insert([
        'name' => 'Duplicado Email DB',
        'document_type' => Guest::DOCUMENT_BI,
        'document_number' => 'UNICO-DOC-001',
        'phone' => '+244 911 222 333',
        'email' => $existing->email,
        'birth_date' => '1990-01-01',
        'nationality' => 'Angolana',
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});

test('guest search filters and pagination work', function () {
    $this->actingAs(User::factory()->admin()->create());

    Guest::factory()->create([
        'name' => 'Carlos Neto',
        'document_type' => Guest::DOCUMENT_PASSPORT,
        'document_number' => 'N1234567',
        'nationality' => 'Portuguesa',
    ]);
    Guest::factory()->create([
        'name' => 'Carlos Silva',
        'document_type' => Guest::DOCUMENT_BI,
        'document_number' => '001122334LA045',
        'nationality' => 'Angolana',
    ]);

    $this->get(route('admin.guests.index', [
        'search' => 'Carlos',
        'document_type' => Guest::DOCUMENT_PASSPORT,
        'nationality' => 'Portuguesa',
    ]))
        ->assertOk()
        ->assertSee('Carlos Neto')
        ->assertDontSee('Carlos Silva');

    Guest::factory()->create([
        'name' => 'Hóspede Antigo',
        'created_at' => now()->subDay(),
    ]);
    Guest::factory()->count(10)->create();

    $this->get(route('admin.guests.index'))
        ->assertOk()
        ->assertSee('A mostrar 1 a 10 de 13 hóspedes')
        ->assertDontSee('Hóspede Antigo');

    $this->get(route('admin.guests.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('Hóspede Antigo');
});

test('a guest can be viewed edited without unique conflicts and deleted', function () {
    $this->actingAs(User::factory()->admin()->create());
    $guest = Guest::factory()->create([
        'name' => 'João Domingos',
        'document_type' => Guest::DOCUMENT_BI,
        'document_number' => '008877665LA033',
        'phone' => '+244 922 111 000',
        'email' => 'joao.domingos@example.com',
        'birth_date' => '1988-03-20',
        'nationality' => 'Angolana',
    ]);

    $this->get(route('admin.guests.show', $guest))
        ->assertOk()
        ->assertSee('João Domingos')
        ->assertSee('008877665LA033')
        ->assertSee('20/03/1988');

    $this->get(route('admin.guests.edit', $guest))
        ->assertOk()
        ->assertSee('value="João Domingos"', false);

    $this->put(route('admin.guests.update', $guest), [
        'name' => 'João Domingos Actualizado',
        'document_type' => Guest::DOCUMENT_BI,
        'document_number' => '008877665LA033',
        'phone' => '+244 922 999 888',
        'email' => 'joao.domingos@example.com',
        'birth_date' => '1988-03-20',
        'nationality' => 'Angolana',
    ])
        ->assertRedirect(route('admin.guests.show', $guest))
        ->assertSessionHas('success', 'Hóspede actualizado com sucesso.');

    expect($guest->fresh()->name)->toBe('João Domingos Actualizado')
        ->and($guest->fresh()->phone)->toBe('+244 922 999 888');

    $this->delete(route('admin.guests.destroy', $guest))
        ->assertRedirect(route('admin.guests.index'))
        ->assertSessionHas('success', 'Hóspede eliminado com sucesso.');

    $this->assertDatabaseMissing('guests', ['id' => $guest->id]);
});

test('guest reports filter records and validate date range', function () {
    $this->actingAs(User::factory()->admin()->create());

    $matching = Guest::factory()->create([
        'name' => 'Beatriz Lopes',
        'document_type' => Guest::DOCUMENT_BI,
        'nationality' => 'Angolana',
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);
    Guest::factory()->create([
        'name' => 'Beatriz Antiga',
        'document_type' => Guest::DOCUMENT_BI,
        'nationality' => 'Angolana',
        'created_at' => Carbon::parse('2026-10-10 09:00:00'),
    ]);

    $this->get(route('admin.guests.report', [
        'search' => 'Beatriz',
        'document_type' => Guest::DOCUMENT_BI,
        'nationality' => 'Angolana',
        'start_date' => '2026-10-12',
        'end_date' => '2026-10-12',
    ]))
        ->assertOk()
        ->assertViewIs('admin.guests.report')
        ->assertViewHas('guests', fn ($guests) => $guests->modelKeys() === [$matching->id])
        ->assertViewHas('totalGuests', 1)
        ->assertViewHas('nationalitiesCount', 1);

    $this->from(route('admin.guests.index'))
        ->get(route('admin.guests.report', [
            'start_date' => '2026-10-15',
            'end_date' => '2026-10-12',
        ]))
        ->assertRedirect(route('admin.guests.index'))
        ->assertSessionHasErrors([
            'end_date' => 'A data final deve ser igual ou posterior à data inicial.',
        ]);
});
