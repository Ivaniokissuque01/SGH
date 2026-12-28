<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('users:create-admin')]
#[Description('Cria uma conta de acesso inicial com credenciais introduzidas em segurança')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        $name = trim((string) $this->ask('Nome do primeiro utilizador'));
        $email = mb_strtolower(trim((string) $this->ask('E-mail da primeira conta')));
        $password = (string) $this->secret('Palavra-passe (mínimo 12 caracteres)');
        $passwordConfirmation = (string) $this->secret('Confirme a palavra-passe');

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $passwordConfirmation,
        ], [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:12', 'same:password_confirmation'],
        ], [
            'name.required' => 'Introduza o nome do primeiro utilizador.',
            'email.required' => 'Introduza o endereço de e-mail da primeira conta.',
            'email.email' => 'Introduza um endereço de e-mail válido.',
            'email.unique' => 'Já existe uma conta com esse endereço de e-mail.',
            'password.required' => 'Introduza uma palavra-passe.',
            'password.min' => 'A palavra-passe deve ter pelo menos 12 caracteres.',
            'password.same' => 'As palavras-passe devem coincidir.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'is_active' => true,
        ]);

        $this->info('Conta de acesso criada com sucesso.');

        return self::SUCCESS;
    }
}
