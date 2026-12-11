<?php

namespace App\Http\Controllers;

use App\Models\Aviso;
use App\Models\Turmas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AvisosController extends Controller
{
    /**
     * Mural de avisos do aluno e comunicados institucionais.
     */
    public function index(Request $request): View
    {
        $tipoFiltro = $request->query('tipo');
        $query = Aviso::with('turma');

        if ($tipoFiltro) {
            $query->where('tipo', $tipoFiltro);
        }

        $dados = $query->latest()->get();
        $turmas = Turmas::orderBy('nome')->get();

        return view('avisos.list', compact('dados', 'turmas', 'tipoFiltro'));
    }

    /**
     * Formulário de novo comunicado ou aviso.
     */
    public function create(): View
    {
        $data = new Aviso;
        $turmas = Turmas::orderBy('nome')->get();

        return view('avisos.form', compact('data', 'turmas'));
    }

    /**
     * Publica um aviso ou alteração de aula no mural.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'conteudo' => ['required', 'string'],
            'tipo' => ['required', Rule::in(['institucional', 'urgente', 'aula_alterada', 'coordenacao'])],
            'autor' => ['required', 'string', 'max:100'],
            'turma_id' => ['nullable', 'integer', 'exists:turmas,id'],
        ]);

        Aviso::create($validated);

        return redirect()->route('aviso.index')->with('success', 'Aviso publicado com sucesso no mural da escola.');
    }

    /**
     * Formulário de edição de aviso.
     */
    public function edit(Aviso $aviso): View
    {
        $data = $aviso;
        $turmas = Turmas::orderBy('nome')->get();

        return view('avisos.form', compact('data', 'turmas'));
    }

    /**
     * Atualização de aviso existente.
     */
    public function update(Request $request, Aviso $aviso): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'conteudo' => ['required', 'string'],
            'tipo' => ['required', Rule::in(['institucional', 'urgente', 'aula_alterada', 'coordenacao'])],
            'autor' => ['required', 'string', 'max:100'],
            'turma_id' => ['nullable', 'integer', 'exists:turmas,id'],
        ]);

        $aviso->update($validated);

        return redirect()->route('aviso.index')->with('success', 'Aviso atualizado com sucesso.');
    }

    /**
     * Exclusão de aviso.
     */
    public function destroy(Aviso $aviso): RedirectResponse
    {
        $aviso->delete();

        return redirect()->route('aviso.index')->with('success', 'Aviso removido do mural.');
    }

    /**
     * Busca de avisos por palavra-chave.
     */
    public function search(Request $request): View
    {
        $validated = $request->validate([
            'tipo' => ['required', Rule::in(['titulo', 'conteudo', 'autor'])],
            'valor' => ['nullable', 'string', 'max:255'],
        ]);

        $valor = trim($validated['valor'] ?? '');
        $query = Aviso::with('turma');

        if ($valor !== '') {
            $query->where($validated['tipo'], 'like', "%{$valor}%");
        }

        $dados = $query->latest()->get();
        $turmas = Turmas::orderBy('nome')->get();
        $tipoFiltro = null;

        return view('avisos.list', compact('dados', 'turmas', 'tipoFiltro'));
    }
}
