<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('users:promote-admin {email : E-mail da conta existente}')]
#[Description('Promove uma conta existente a administradora')]
class PromoteUserToAdmin extends Command
{
    public function handle(): int
    {
        $email = trim((string) $this->argument('email'));
        $user = User::query()->where('email', $email)->first();

        if ($user === null) {
            $this->error('Não foi encontrada uma conta com esse endereço de e-mail.');

            return self::FAILURE;
        }

        if ($user->isAdmin()) {
            $this->info('Esta conta já tem acesso de administrador.');

            return self::SUCCESS;
        }

        $user->forceFill(['is_admin' => true])->save();

        $this->info('Acesso de administrador concedido.');

        return self::SUCCESS;
    }
}
