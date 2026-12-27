<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FirstLoginPasswordController extends Controller
{
    public function edit(): View
    {
        return view('auth.first-login-password');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:12', 'confirmed', 'different:current_password'],
        ], [
            'password.min' => 'A nova palavra-passe deve ter pelo menos 12 caracteres.',
            'password.confirmed' => 'A confirmação da palavra-passe não coincide.',
            'password.different' => 'A nova palavra-passe deve ser diferente da actual.',
        ]);

        $request->user()->update([
            'password' => $validated['password'],
            'password_change_required' => false,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Palavra-passe alterada com sucesso.');
    }
}
