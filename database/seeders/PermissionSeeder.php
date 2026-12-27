<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Profile;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            ['name' => 'dashboard.view', 'module' => 'dashboard', 'description' => 'Visualizar painel principal'],
            ['name' => 'room-types.manage', 'module' => 'rooms', 'description' => 'Gerir tipos de quarto'],
            ['name' => 'rooms.manage', 'module' => 'rooms', 'description' => 'Gerir quartos e estados'],
            ['name' => 'guests.manage', 'module' => 'guests', 'description' => 'Gerir hóspedes e clientes empresariais'],
            ['name' => 'employees.manage', 'module' => 'employees', 'description' => 'Gerir funcionários'],
            ['name' => 'reservations.manage', 'module' => 'reservations', 'description' => 'Gerir reservas'],
            ['name' => 'stays.manage', 'module' => 'stays', 'description' => 'Efectuar check-in e check-out'],
            ['name' => 'services.manage', 'module' => 'services', 'description' => 'Gerir serviços e consumos'],
            ['name' => 'payments.manage', 'module' => 'finance', 'description' => 'Registar pagamentos e recibos'],
            ['name' => 'payments.void', 'module' => 'finance', 'description' => 'Anular ou estornar pagamentos'],
            ['name' => 'invoices.manage', 'module' => 'finance', 'description' => 'Emitir e anular facturas'],
            ['name' => 'cash-registers.manage', 'module' => 'finance', 'description' => 'Abrir e fechar caixa'],
            ['name' => 'housekeeping.manage', 'module' => 'operations', 'description' => 'Gerir tarefas de limpeza'],
            ['name' => 'maintenance.manage', 'module' => 'operations', 'description' => 'Gerir ordens de manutenção'],
            ['name' => 'reports.view', 'module' => 'reports', 'description' => 'Gerar e exportar relatórios PDF'],
            ['name' => 'profiles.manage', 'module' => 'system', 'description' => 'Gerir perfis e permissões'],
            ['name' => 'users.manage', 'module' => 'system', 'description' => 'Gerir contas de acesso'],
            ['name' => 'settings.manage', 'module' => 'system', 'description' => 'Gerir definições do hotel'],
            ['name' => 'activity-logs.view', 'module' => 'system', 'description' => 'Consultar registo de auditoria'],
        ];

        $idsByName = [];

        foreach ($permissions as $permission) {
            $record = Permission::query()->firstOrCreate(
                ['name' => $permission['name']],
                [
                    'module' => $permission['module'],
                    'description' => $permission['description'],
                ],
            );

            $idsByName[$permission['name']] = $record->id;
        }

        $admin = Profile::query()->where('slug', 'administrador')->first();
        if ($admin !== null) {
            $admin->permissions()->syncWithoutDetaching(array_values($idsByName));
        }

        $manager = Profile::query()->where('slug', 'gerente')->first();
        if ($manager !== null) {
            $manager->permissions()->syncWithoutDetaching(collect([
                'dashboard.view', 'room-types.manage', 'rooms.manage', 'guests.manage',
                'employees.manage', 'reservations.manage', 'stays.manage', 'services.manage',
                'payments.manage', 'invoices.manage', 'cash-registers.manage',
                'housekeeping.manage', 'maintenance.manage', 'reports.view', 'activity-logs.view',
            ])->map(fn (string $name): int => $idsByName[$name])->all());
        }

        $receptionist = Profile::query()->where('slug', 'recepcionista')->first();
        if ($receptionist !== null) {
            $receptionist->permissions()->syncWithoutDetaching(collect([
                'dashboard.view', 'guests.manage', 'reservations.manage', 'stays.manage',
                'services.manage', 'payments.manage', 'invoices.manage', 'cash-registers.manage',
            ])->map(fn (string $name): int => $idsByName[$name])->all());
        }

        $housekeeping = Profile::query()->where('slug', 'governanca')->first();
        if ($housekeeping !== null) {
            $housekeeping->permissions()->syncWithoutDetaching(collect([
                'dashboard.view', 'housekeeping.manage', 'maintenance.manage',
            ])->map(fn (string $name): int => $idsByName[$name])->all());
        }
    }
}
