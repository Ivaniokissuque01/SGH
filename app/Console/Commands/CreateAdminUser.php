<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('users:create-admin')]
#[Description('Cria uma conta de administrador com credenciais introduzidas em segurança')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        $name = trim((string) $this->ask('Nome do administrador'));
        $email = mb_strtolower(trim((string) $this->ask('E-mail do administrador')));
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
            'name.required' => 'Introduza o nome do administrador.',
            'email.required' => 'Introduza o endereço de e-mail do administrador.',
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

        $user = new User([
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ]);
        $user->forceFill(['is_admin' => true])->save();

        $this->info('Conta de administrador criada com sucesso.');

        return self::SUCCESS;
    }
}
