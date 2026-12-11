<?php

namespace App\Http\Controllers;

use App\Models\Materiais_didaticos;
use App\Models\Turmas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MateriaisDidaticosController extends Controller
{
    /**
     * Listagem de materiais didáticos com filtro por turma.
     */
    public function index(Request $request): View
    {
        $turmaFiltro = $request->query('turma_id');
        $query = Materiais_didaticos::with('turma');

        if ($turmaFiltro) {
            $query->where('turma_id', $turmaFiltro);
        }

        $dados = $query->orderBy('titulo')->get();
        $turmas = Turmas::orderBy('nome')->get();

        return view('materiais.list', compact('dados', 'turmas', 'turmaFiltro'));
    }

    /**
     * Formulário de cadastro de novo material didático.
     */
    public function create(): View
    {
        $data = new Materiais_didaticos;
        $turmas = Turmas::with('material')->orderBy('nome')->get();

        return view('materiais.form', compact('data', 'turmas'));
    }

    /**
     * Salva o material didático com upload de arquivo ou link e vínculo exclusivo com turma.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'autor' => ['required', 'string', 'max:120'],
            'edicao' => ['nullable', 'string', 'max:50'],
            'turma_id' => ['nullable', 'integer', 'exists:turmas,id', Rule::unique('materiais_didaticos', 'turma_id')],
            'descricao' => ['nullable', 'string'],
            'link_digital' => ['nullable', 'url', 'max:255'],
            'arquivo' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,epub', 'max:51200'],
        ], [
            'turma_id.unique' => 'Esta turma já possui um material didático específico vinculado.',
        ]);

        if ($request->hasFile('arquivo')) {
            $validated['arquivo_path'] = $request->file('arquivo')->store('materiais', 'public');
        }

        Materiais_didaticos::create($validated);

        return redirect()->route('material.index')->with('success', 'Material didático cadastrado com sucesso.');
    }

    /**
     * Formulário de edição de material didático.
     */
    public function edit(Materiais_didaticos $material): View
    {
        $data = $material;
        $turmas = Turmas::with('material')->orderBy('nome')->get();

        return view('materiais.form', compact('data', 'turmas'));
    }

    /**
     * Atualização de material didático mantendo a exclusividade da turma.
     */
    public function update(Request $request, Materiais_didaticos $material): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'autor' => ['required', 'string', 'max:120'],
            'edicao' => ['nullable', 'string', 'max:50'],
            'turma_id' => ['nullable', 'integer', 'exists:turmas,id', Rule::unique('materiais_didaticos', 'turma_id')->ignore($material->id)],
            'descricao' => ['nullable', 'string'],
            'link_digital' => ['nullable', 'url', 'max:255'],
            'arquivo' => ['nullable', 'file', 'mimes:pdf,doc,docx,zip,epub', 'max:51200'],
        ], [
            'turma_id.unique' => 'Esta turma já possui outro material didático específico vinculado.',
        ]);

        if ($request->hasFile('arquivo')) {
            $arquivoAnterior = $material->arquivo_path;
            $validated['arquivo_path'] = $request->file('arquivo')->store('materiais', 'public');

            if ($arquivoAnterior && Storage::disk('public')->exists($arquivoAnterior)) {
                Storage::disk('public')->delete($arquivoAnterior);
            }
        }

        $material->update($validated);

        return redirect()->route('material.index')->with('success', 'Material didático atualizado com sucesso.');
    }

    /**
     * Remoção de material didático e exclusão de arquivo físico.
     */
    public function destroy(Materiais_didaticos $material): RedirectResponse
    {
        if ($material->arquivo_path && Storage::disk('public')->exists($material->arquivo_path)) {
            Storage::disk('public')->delete($material->arquivo_path);
        }

        $material->delete();

        return redirect()->route('material.index')->with('success', 'Material didático removido com sucesso.');
    }

    /**
     * Download seguro do recurso digital.
     */
    public function download(Materiais_didaticos $material): BinaryFileResponse|RedirectResponse
    {
        if ($material->arquivo_path && Storage::disk('public')->exists($material->arquivo_path)) {
            return response()->download(Storage::disk('public')->path($material->arquivo_path), $material->titulo.'.'.pathinfo($material->arquivo_path, PATHINFO_EXTENSION));
        }

        if ($material->link_digital) {
            return redirect()->away($material->link_digital);
        }

        return redirect()->back()->with('error', 'Nenhum arquivo ou link digital disponível para este material.');
    }

    /**
     * Busca de materiais didáticos.
     */
    public function search(Request $request): View
    {
        $validated = $request->validate([
            'tipo' => ['required', Rule::in(['titulo', 'autor'])],
            'valor' => ['nullable', 'string', 'max:255'],
        ]);

        $valor = trim($validated['valor'] ?? '');
        $query = Materiais_didaticos::with('turma');

        if ($valor !== '') {
            $query->where($validated['tipo'], 'like', "%{$valor}%");
        }

        $dados = $query->orderBy('titulo')->get();
        $turmas = Turmas::orderBy('nome')->get();
        $turmaFiltro = null;

        return view('materiais.list', compact('dados', 'turmas', 'turmaFiltro'));
    }
}
