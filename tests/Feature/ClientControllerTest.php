<?php

use App\Models\Client;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfDocument;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

test('the client index renders the client table for an authenticated user', function () {
    $this->actingAs(User::factory()->admin()->create());

    $activeClient = Client::factory()->create([
        'status' => 'active',
        'name' => 'Cliente Ativo',
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);
    Client::factory()->create(['status' => 'inactive', 'name' => 'Cliente Inativo']);

    $this->get(route('admin.clients.index'))
        ->assertOk()
        ->assertSee('Cliente Ativo')
        ->assertSee('Cliente Inativo')
        ->assertSee($activeClient->client_code)
        ->assertSee('Lista de clientes')
        ->assertSee('Código')
        ->assertSee('Nome completo')
        ->assertSee('Data de registo')
        ->assertSee('Ações')
        ->assertSee('Pesquisar pelo código do cliente')
        ->assertSee('Cadastrar cliente')
        ->assertSee('Gerar relatório')
        ->assertSee('Ver detalhes')
        ->assertSee('Editar cliente')
        ->assertSee('Eliminar cliente')
        ->assertSee('12/10/2026')
        ->assertDontSee('guest-img/pic-1.jpg');
});

test('the client index searches and paginates matching clients', function () {
    $this->actingAs(User::factory()->admin()->create());

    $searchableClient = Client::factory()->create([
        'name' => 'Cliente pesquisável',
        'email' => 'busca@example.com',
    ]);
    Client::factory()->create([
        'name' => 'Cliente ignorado',
        'email' => 'outro@example.com',
    ]);

    $this->get(route('admin.clients.index', ['search' => 'Cliente pesquisável']))
        ->assertOk()
        ->assertSee('Nenhum cliente encontrado.')
        ->assertDontSee('busca@example.com');

    $this->get(route('admin.clients.index', ['search' => $searchableClient->client_code]))
        ->assertOk()
        ->assertSee($searchableClient->name)
        ->assertDontSee('Cliente ignorado');

    $this->get(route('admin.clients.index', [
        'search' => substr($searchableClient->client_code, 4, 3),
    ]))
        ->assertOk()
        ->assertSee($searchableClient->name)
        ->assertDontSee('Cliente ignorado');

    foreach (range(1, 11) as $index) {
        Client::factory()->create([
            'name' => sprintf('Cliente de pagina %02d', $index),
            'created_at' => now()->subMinutes(11 - $index),
        ]);
    }

    $this->get(route('admin.clients.index'))
        ->assertOk()
        ->assertSee('Cliente de pagina 11')
        ->assertDontSee('Cliente de pagina 01');

    $this->get(route('admin.clients.index', ['page' => 2]))
        ->assertOk()
        ->assertSee('Cliente de pagina 01');
});

test('a client can be viewed in detail', function () {
    $this->actingAs(User::factory()->admin()->create());

    $client = Client::factory()->create([
        'name' => 'Maria Silva',
        'email' => 'maria@example.com',
    ]);

    $this->get(route('admin.clients.show', $client))
        ->assertOk()
        ->assertSee('Dados do cliente')
        ->assertSee('Maria Silva')
        ->assertSee('maria@example.com')
        ->assertSee('Editar cliente');
});

test('a client can be created', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->get(route('admin.clients.create'))
        ->assertOk()
        ->assertSee('Data de registo')
        ->assertSee(now()->format('d/m/Y'))
        ->assertSee('readonly', false)
        ->assertDontSee('name="created_at"', false);

    $this->post(route('admin.clients.store'), [
        'name' => 'Maria Silva',
        'email' => 'maria@example.com',
        'phone' => '+244 923 000 000',
        'status' => 'active',
    ])
        ->assertRedirect(route('admin.clients.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('clients', [
        'name' => 'Maria Silva',
        'email' => 'maria@example.com',
        'phone' => '+244 923 000 000',
        'status' => 'active',
    ]);

    $client = Client::query()->where('email', 'maria@example.com')->firstOrFail();

    expect($client->client_code)->toMatch('/^CLI-[A-F0-9]{6}-\d{2}$/')
        ->and(substr($client->client_code, -2))->toBe($client->created_at->format('y'));
});

test('new clients receive unique client codes', function () {
    $clients = Client::factory()->count(2)->create();

    expect($clients[0]->client_code)->toMatch('/^CLI-[A-F0-9]{6}-\d{2}$/')
        ->and($clients[1]->client_code)->toMatch('/^CLI-[A-F0-9]{6}-\d{2}$/')
        ->and($clients[0]->client_code)->not->toBe($clients[1]->client_code);
});

test('client code uses the registration year', function () {
    $client = Client::factory()->create([
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);

    expect($client->client_code)->toMatch('/^CLI-[A-F0-9]{6}-26$/');
});

test('legacy client codes gain the registration year during migration', function () {
    $client = Client::factory()->create([
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);

    DB::table('clients')
        ->where('id', $client->id)
        ->update(['client_code' => 'CLI-B7D432']);

    $migration = require database_path('migrations/2026_12_22_211812_update_client_code_format_on_clients_table.php');
    $migration->up();

    expect($client->fresh()->client_code)->toBe('CLI-B7D432-26');
});

test('the database rejects duplicate client codes', function () {
    $client = Client::factory()->create();

    expect(fn () => DB::table('clients')->insert([
        'client_code' => $client->client_code,
        'name' => 'Cliente duplicado',
        'email' => 'duplicado@example.com',
        'status' => 'active',
        'created_at' => now(),
        'updated_at' => now(),
    ]))->toThrow(QueryException::class);
});

test('duplicate client-code migration preserves the existing column and codes', function () {
    $client = Client::factory()->create();
    $clientCode = $client->client_code;
    $migration = require database_path('migrations/2026_12_22_212916_add_client_code_to_clients_table--table=clients.php');

    $migration->up();
    $migration->down();

    expect(Schema::hasColumn('clients', 'client_code'))->toBeTrue()
        ->and($client->fresh()->client_code)->toBe($clientCode);
});

test('client report downloads a PDF filtered by registration date', function () {
    $this->actingAs(User::factory()->admin()->create());

    $clientInRange = Client::factory()->create([
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);
    Client::factory()->create([
        'created_at' => Carbon::parse('2026-10-11 09:00:00'),
    ]);
    Client::factory()->create([
        'created_at' => Carbon::parse('2026-10-13 09:00:00'),
    ]);

    $pdf = Mockery::mock(DomPdfDocument::class);
    $pdf->shouldReceive('setPaper')
        ->once()
        ->with('a4', 'landscape')
        ->andReturnSelf();
    $pdf->shouldReceive('download')
        ->once()
        ->with('relatorio-clientes.pdf')
        ->andReturn(response('PDF', 200, ['Content-Type' => 'application/pdf']));

    Pdf::shouldReceive('loadView')
        ->once()
        ->with('admin.clients.report.index', Mockery::on(function (array $data) use ($clientInRange): bool {
            $clientIds = $data['clients']->modelKeys();

            return count($clientIds) === 1
                && (int) $clientIds[0] === $clientInRange->id
                && $data['startDate'] === '2026-10-12'
                && $data['endDate'] === '2026-10-12';
        }))
        ->andReturn($pdf);

    $this->get(route('admin.clients.report', [
        'start_date' => '2026-10-12',
        'end_date' => '2026-10-12',
    ]))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

test('client report generates a valid PDF response', function () {
    $this->actingAs(User::factory()->admin()->create());

    Client::factory()->create();

    $response = $this->get(route('admin.clients.report'))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    expect(substr($response->getContent(), 0, 5))->toBe('%PDF-');
});

test('client report rejects a reversed registration date range', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->from(route('admin.clients.index'))
        ->followingRedirects()
        ->get(route('admin.clients.report', [
            'start_date' => '2026-10-13',
            'end_date' => '2026-10-12',
        ]))
        ->assertOk()
        ->assertSee('A data final deve ser igual ou posterior à data inicial.');
});

test('client report rejects registration dates that do not match the requested format', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->from(route('admin.clients.index'))
        ->followingRedirects()
        ->get(route('admin.clients.report', [
            'start_date' => '12/10/2026',
            'end_date' => '13/10/2026',
        ]))
        ->assertOk()
        ->assertSee('The start date field must match the format Y-m-d.')
        ->assertSee('The end date field must match the format Y-m-d.');
});

test('client PDF report includes the required client fields', function () {
    $client = Client::factory()->create([
        'name' => 'Maria Silva',
        'email' => 'maria@example.com',
        'phone' => '+244 923 000 000',
        'status' => 'active',
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);

    $this->view('admin.clients.report.index', [
        'clients' => collect([$client]),
        'startDate' => null,
        'endDate' => null,
    ])
        ->assertSee('SGH – Sistema de Gestão Hoteleira')
        ->assertSee($client->client_code)
        ->assertSee('Maria Silva')
        ->assertSee('maria@example.com')
        ->assertSee('+244 923 000 000')
        ->assertSee('12/10/2026')
        ->assertSee('Data de geração:')
        ->assertSee('Ativo');
});

test('client creation rejects missing required fields', function () {
    $this->actingAs(User::factory()->admin()->create());

    $this->from(route('admin.clients.create'))
        ->post(route('admin.clients.store'), [])
        ->assertRedirect(route('admin.clients.create'))
        ->assertInvalid(['name', 'email', 'status']);

    expect(Client::count())->toBe(0);
});

test('a client can be updated', function () {
    $this->actingAs(User::factory()->admin()->create());

    $client = Client::factory()->create([
        'name' => 'Nome antigo',
        'email' => 'old@example.com',
        'created_at' => Carbon::parse('2026-10-12 09:00:00'),
    ]);
    $clientCode = $client->client_code;
    $registrationDate = $client->created_at;

    $this->get(route('admin.clients.edit', $client))
        ->assertOk()
        ->assertSee('Nome antigo')
        ->assertSee('old@example.com')
        ->assertSee('Data de registo')
        ->assertSee('value="12/10/2026"', false)
        ->assertSee('readonly', false)
        ->assertDontSee('name="created_at"', false);

    $this->put(route('admin.clients.update', $client), [
        'name' => 'Nome novo',
        'email' => 'new@example.com',
        'phone' => '+244 912 111 222',
        'status' => 'inactive',
        'created_at' => '2020-01-01 00:00:00',
    ])
        ->assertRedirect(route('admin.clients.index'))
        ->assertSessionHas('success');

    expect($client->fresh()->only(['name', 'email', 'phone', 'status']))->toBe([
        'name' => 'Nome novo',
        'email' => 'new@example.com',
        'phone' => '+244 912 111 222',
        'status' => 'inactive',
    ])
        ->and($client->fresh()->client_code)->toBe($clientCode);

    expect($client->fresh()->created_at->format('Y-m-d H:i:s'))
        ->toBe($registrationDate->format('Y-m-d H:i:s'));
});

test('a client can be deleted', function () {
    $this->actingAs(User::factory()->admin()->create());

    $client = Client::factory()->create();

    $this->delete(route('admin.clients.destroy', $client))
        ->assertRedirect(route('admin.clients.index'))
        ->assertSessionHas('success');

    $this->assertModelMissing($client);
});
