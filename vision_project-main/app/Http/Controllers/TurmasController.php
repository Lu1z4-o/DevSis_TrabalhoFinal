<?php

namespace App\Http\Controllers;

use App\Models\Materiais_didaticos;
use App\Models\Turmas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TurmasController extends Controller
{
    /**
     * Exibe a listagem de turmas com material específico e professores.
     */
    public function index(Request $request): View
    {
        $turnoFiltro = $request->query('turno');
        $query = Turmas::with(['material', 'professores'])->withCount('professores');

        if ($turnoFiltro) {
            $query->where('turno', $turnoFiltro);
        }

        $dados = $query->orderBy('nome')->get();

        return view('turmas.list', compact('dados', 'turnoFiltro'));
    }

    /**
     * Exibe o formulário de cadastro de nova turma.
     */
    public function create(): View
    {
        $data = new Turmas;
        $materiaisDisponiveis = Materiais_didaticos::whereNull('turma_id')->orderBy('titulo')->get();

        return view('turmas.form', compact('data', 'materiaisDisponiveis'));
    }

    /**
     * Salva uma nova turma no banco de dados e vincula material específico se selecionado.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());
        $materialId = $validated['material_id'] ?? null;
        unset($validated['material_id']);

        $turma = Turmas::create($validated);

        if ($materialId) {
            Materiais_didaticos::where('id', $materialId)->update(['turma_id' => $turma->id]);
        }

        return redirect()->route('turma.index')->with('success', 'Turma cadastrada com sucesso.');
    }

    /**
     * Exibe o formulário de edição da turma.
     */
    public function edit(Turmas $turma): View
    {
        $turma->load('material');
        $data = $turma;
        $materiaisDisponiveis = Materiais_didaticos::whereNull('turma_id')
            ->orWhere('turma_id', $turma->id)
            ->orderBy('titulo')
            ->get();

        return view('turmas.form', compact('data', 'materiaisDisponiveis'));
    }

    /**
     * Atualiza os dados de uma turma existente e sincroniza seu material específico.
     */
    public function update(Request $request, Turmas $turma): RedirectResponse
    {
        $validated = $request->validate($this->validationRules($turma));
        $materialId = $validated['material_id'] ?? null;
        unset($validated['material_id']);

        $turma->update($validated);

        // Sincroniza material didático específico da turma
        Materiais_didaticos::where('turma_id', $turma->id)
            ->when($materialId, fn ($q) => $q->where('id', '!=', $materialId))
            ->update(['turma_id' => null]);

        if ($materialId) {
            Materiais_didaticos::where('id', $materialId)->update(['turma_id' => $turma->id]);
        }

        return redirect()->route('turma.index')->with('success', 'Turma atualizada com sucesso.');
    }

    /**
     * Remove uma turma do banco de dados, protegendo vínculos existentes.
     */
    public function destroy(Turmas $turma): RedirectResponse
    {
        if ($turma->professores()->exists()) {
            return redirect()->route('turma.index')->with('error', 'Não é possível excluir uma turma que possui professores vinculados.');
        }

        $turma->delete();

        return redirect()->route('turma.index')->with('success', 'Turma removida com sucesso.');
    }

    /**
     * Filtra turmas conforme o campo e termo informados.
     */
    public function search(Request $request): View
    {
        $validated = $request->validate([
            'tipo' => ['required', Rule::in(['nome', 'ano_letivo', 'turno', 'sala'])],
            'valor' => ['nullable', 'string', 'max:255'],
        ]);

        $valor = trim($validated['valor'] ?? '');
        $query = Turmas::with(['material', 'professores'])->withCount('professores');

        if ($valor !== '') {
            $query->where($validated['tipo'], 'like', "%{$valor}%");
        }

        $dados = $query->orderBy('nome')->get();
        $turnoFiltro = null;

        return view('turmas.list', compact('dados', 'turnoFiltro'));
    }

    /**
     * Retorna as regras de validação para cadastro e atualização.
     *
     * @return array<string, array<int, mixed>>
     */
    private function validationRules(?Turmas $turma = null): array
    {
        return [
            'nome' => ['required', 'string', 'max:100'],
            'ano_letivo' => ['nullable', 'string', 'size:4', 'regex:/^[0-9]{4}$/'],
            'turno' => ['required', 'string', Rule::in(['manha', 'tarde', 'noite', 'integral'])],
            'sala' => ['nullable', 'string', 'max:50'],
            'material_id' => [
                'nullable',
                'integer',
                Rule::exists('materiais_didaticos', 'id')->where(function ($query) use ($turma) {
                    $query->whereNull('turma_id');
                    if ($turma) {
                        $query->orWhere('turma_id', $turma->id);
                    }
                }),
            ],
        ];
    }
}
