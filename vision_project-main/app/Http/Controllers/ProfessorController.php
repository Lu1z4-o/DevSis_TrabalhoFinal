<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Professor;
use App\Models\Turmas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfessorController extends Controller
{
    public function index(): View
    {
        $dados = Professor::with(['turma', 'turmas'])->orderBy('name')->get();

        return view('professores.list', compact('dados'));
    }

    public function create(): View
    {
        $data = new Professor;
        $turmas = Turmas::orderBy('nome')->get();

        return view('professores.form', compact('data', 'turmas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('professores', 'public');
        }

        $turmaIds = $validated['turma_ids'] ?? (isset($validated['turma_id']) && $validated['turma_id'] !== '' ? [$validated['turma_id']] : []);
        unset($validated['turma_ids']);
        unset($validated['turma_id']);
        $validated['turma_id'] = $turmaIds[0] ?? null;

        $professor = Professor::create($validated);
        $professor->turmas()->sync($turmaIds);

        if (! Aluno::where('cpf', $professor->cpf)->exists()) {
            $seq = Aluno::where('categoria', 'professor')->count() + 1;
            while (Aluno::where('identificador_unico', sprintf('PROF-%s-%04d', date('Y'), $seq))->exists()) {
                $seq++;
            }

            Aluno::create([
                'cpf' => $professor->cpf,
                'identificador_unico' => sprintf('PROF-%s-%04d', date('Y'), $seq),
                'nome' => $professor->name,
                'data_nascimento' => '1990-01-01',
                'telefone' => $professor->telefone,
                'categoria' => 'professor',
                'turma_id' => $professor->turma_id,
                'status_matricula' => 'ativa',
                'cargo_funcao' => 'Professor de Idiomas',
                'escala_trabalho' => 'Segunda a Sexta (40h)',
                'ultimo_acesso_em' => now(),
            ]);
        }

        return redirect()->route('professor.index')->with('success', 'Professor cadastrado com sucesso.');
    }

    public function edit(Professor $professor): View
    {
        $data = $professor;
        $turmas = Turmas::orderBy('nome')->get();
        $data->load('turmas');

        return view('professores.form', compact('data', 'turmas'));
    }

    public function update(Request $request, Professor $professor): RedirectResponse
    {
        $validated = $request->validate($this->validationRules($professor));
        $turmaIds = $validated['turma_ids'] ?? (isset($validated['turma_id']) && $validated['turma_id'] !== '' ? [$validated['turma_id']] : []);
        unset($validated['turma_ids']);
        unset($validated['turma_id']);
        $validated['turma_id'] = $turmaIds[0] ?? null;

        $cpfAnterior = $professor->cpf;

        if ($request->hasFile('foto')) {
            $fotoAnterior = $professor->foto;
            $validated['foto'] = $request->file('foto')->store('professores', 'public');
            $professor->update($validated);

            if ($fotoAnterior !== null) {
                Storage::disk('public')->delete($fotoAnterior);
            }
        } else {
            unset($validated['foto']);
            $professor->update($validated);
        }

        $professor->turmas()->sync($turmaIds);

        Aluno::where('cpf', $cpfAnterior)->where('categoria', 'professor')->update([
            'nome' => $professor->name,
            'cpf' => $professor->cpf,
            'telefone' => $professor->telefone,
            'turma_id' => $professor->turma_id,
        ]);

        return redirect()->route('professor.index')->with('success', 'Professor atualizado com sucesso.');
    }

    public function destroy(Professor $professor): RedirectResponse
    {
        if ($professor->foto !== null) {
            Storage::disk('public')->delete($professor->foto);
        }

        Aluno::where('cpf', $professor->cpf)->where('categoria', 'professor')->delete();
        $professor->delete();

        return redirect()->route('professor.index')->with('success', 'Professor removido com sucesso.');
    }

    public function search(Request $request): View
    {
        $validated = $request->validate([
            'tipo' => ['required', Rule::in(['name', 'cpf', 'email', 'telefone'])],
            'valor' => ['nullable', 'string', 'max:255'],
        ]);

        $valor = trim($validated['valor'] ?? '');
        $query = Professor::with(['turma', 'turmas']);

        if ($valor !== '') {
            $query->where($validated['tipo'], 'like', "%{$valor}%");
        }

        $dados = $query->orderBy('name')->get();

        return view('professores.list', compact('dados'));
    }

    private function validationRules(?Professor $professor = null): array
    {
        $cpfUnique = Rule::unique('professors', 'cpf');
        $emailUnique = Rule::unique('professors', 'email');

        if ($professor !== null) {
            $cpfUnique->ignore($professor->getKey());
            $emailUnique->ignore($professor->getKey());
        }

        return [
            'name' => ['required', 'string', 'max:150'],
            'cpf' => ['required', 'string', 'max:16', $cpfUnique],
            'email' => ['nullable', 'email', 'max:255', $emailUnique],
            'telefone' => ['nullable', 'string', 'max:20'],
            'turma_id' => ['nullable', 'integer', 'exists:turmas,id'],
            'turma_ids' => ['nullable', 'array'],
            'turma_ids.*' => ['integer', 'distinct', 'exists:turmas,id'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }
}
