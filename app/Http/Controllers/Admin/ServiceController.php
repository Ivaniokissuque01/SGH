<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('services', 'name')],
            'category' => ['required', 'string', 'max:100'],
            'unit_price' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
        ], [
            'name.required' => 'O nome do serviÃ§o Ã© obrigatÃ³rio.',
            'name.unique' => 'JÃ¡ existe um serviÃ§o com este nome.',
            'category.required' => 'A categoria do serviÃ§o Ã© obrigatÃ³ria.',
            'unit_price.required' => 'O preÃ§o do serviÃ§o Ã© obrigatÃ³rio.',
            'unit_price.numeric' => 'O preÃ§o do serviÃ§o deve ser numÃ©rico.',
            'unit_price.min' => 'O preÃ§o do serviÃ§o nÃ£o pode ser negativo.',
            'unit_price.max' => 'O preÃ§o do serviÃ§o excede o limite permitido.',
        ]);
        $validated['active'] = true;

        try {
            Service::query()->create($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Erro ao registar o serviÃ§o.');
        }

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'ServiÃ§o registado com sucesso.');
    }
}
