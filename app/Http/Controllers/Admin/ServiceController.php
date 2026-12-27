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
            'unit_price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:9999999999.99'],
        ], [
            'name.required' => 'O nome do serviço é obrigatório.',
            'name.unique' => 'Já existe um serviço com este nome.',
            'category.required' => 'A categoria do serviço é obrigatória.',
            'unit_price.required' => 'O preço do serviço é obrigatório.',
            'unit_price.numeric' => 'O preço do serviço deve ser numérico.',
            'unit_price.decimal' => 'O preço do serviço pode ter no máximo duas casas decimais.',
            'unit_price.min' => 'O preço do serviço não pode ser negativo.',
            'unit_price.max' => 'O preço do serviço excede o limite permitido.',
        ]);
        $validated['active'] = true;

        try {
            Service::query()->create($validated);
        } catch (QueryException $exception) {
            report($exception);

            return back()->withInput()->with('error', 'Erro ao registar o serviço.');
        }

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Serviço registado com sucesso.');
    }
}
