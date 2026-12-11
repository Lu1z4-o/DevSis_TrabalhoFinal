<?php

namespace App\Http\Controllers;

use App\Models\MaterialExtra;
use App\Models\Turmas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MateriaisExtrasController extends Controller
{
    /**
     * Listagem de materiais extras com filtro por turma e busca.
     */
    public function index(Request $request): View
    {
        $turmaFiltro = $request->query('turma_id');
        $query = MaterialExtra::with('turmas');

        if ($turmaFiltro) {
            $query->whereHas('turmas', function ($q) use ($turmaFiltro): void {
                $q->where('turmas.id', $turmaFiltro);
            });
        }

        $dados = $query->orderBy('titulo')->get();
        $turmas = Turmas::orderBy('nome')->get();

        return view('materiais_extras.list', compact('dados', 'turmas', 'turmaFiltro'));
    }

    /**
     * Formulário de cadastro de novo material extra.
     */
    public function create(): View
    {
        $data = new MaterialExtra;
        $turmas = Turmas::orderBy('nome')->get();

        return view('materiais_extras.form', compact('data', 'turmas'));
    }

    /**
     * Salva novo material extra com vínculo às turmas e upload de imagem.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMaterialExtra($request);
        $turmaIds = $validated['turma_ids'] ?? [];
        unset($validated['turma_ids']);

        if ($request->hasFile('imagem')) {
            $validated['imagem'] = $request->file('imagem')->store('materiais-extras', 'public');
        }

        $materialExtra = MaterialExtra::create($validated);
        $materialExtra->turmas()->sync($turmaIds);

        return redirect()->route('material-extra.index')->with('success', 'Material extra cadastrado com sucesso.');
    }

    /**
     * Formulário de edição de material extra.
     */
    public function edit(MaterialExtra $materialExtra): View
    {
        $materialExtra->load('turmas');
        $data = $materialExtra;
        $turmas = Turmas::orderBy('nome')->get();

        return view('materiais_extras.form', compact('data', 'turmas'));
    }

    /**
     * Atualiza material extra, sincroniza turmas e substitui imagem se enviada.
     */
    public function update(Request $request, MaterialExtra $materialExtra): RedirectResponse
    {
        $validated = $this->validateMaterialExtra($request);
        $turmaIds = $validated['turma_ids'] ?? [];
        unset($validated['turma_ids']);

        if ($request->hasFile('imagem')) {
            $imagemAnterior = $materialExtra->imagem;
            $validated['imagem'] = $request->file('imagem')->store('materiais-extras', 'public');
            $materialExtra->update($validated);

            if ($imagemAnterior && Storage::disk('public')->exists($imagemAnterior)) {
                Storage::disk('public')->delete($imagemAnterior);
            }
        } else {
            unset($validated['imagem']);
            $materialExtra->update($validated);
        }

        $materialExtra->turmas()->sync($turmaIds);

        return redirect()->route('material-extra.index')->with('success', 'Material extra atualizado com sucesso.');
    }

    /**
     * Exclui material extra e remove a imagem armazenada.
     */
    public function destroy(MaterialExtra $materialExtra): RedirectResponse
    {
        if ($materialExtra->imagem && Storage::disk('public')->exists($materialExtra->imagem)) {
            Storage::disk('public')->delete($materialExtra->imagem);
        }

        $materialExtra->delete();

        return redirect()->route('material-extra.index')->with('success', 'Material extra removido com sucesso.');
    }

    /**
     * Busca de materiais extras por título, autor ou idioma, com filtro opcional por turma.
     */
    public function search(Request $request): View
    {
        $validated = $request->validate([
            'tipo' => ['required', Rule::in(['titulo', 'autor', 'idioma'])],
            'valor' => ['nullable', 'string', 'max:255'],
            'turma_id' => ['nullable', 'integer', 'exists:turmas,id'],
        ]);

        $valor = trim((string) ($validated['valor'] ?? ''));
        $turmaFiltro = $validated['turma_id'] ?? null;
        $query = MaterialExtra::with('turmas');

        if ($turmaFiltro) {
            $query->whereHas('turmas', function ($q) use ($turmaFiltro): void {
                $q->where('turmas.id', $turmaFiltro);
            });
        }

        if ($valor !== '') {
            $query->where($validated['tipo'], 'like', "%{$valor}%");
        }

        $dados = $query->orderBy('titulo')->get();
        $turmas = Turmas::orderBy('nome')->get();

        return view('materiais_extras.list', compact('dados', 'turmas', 'turmaFiltro'));
    }

    /**
     * Valida os campos de cadastro e atualização de material extra.
     *
     * @return array<string, mixed>
     */
    private function validateMaterialExtra(Request $request): array
    {
        return $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'autor' => ['required', 'string', 'max:120'],
            'idioma' => ['nullable', 'string', 'max:60'],
            'descricao' => ['nullable', 'string'],
            'link_digital' => ['nullable', 'url', 'max:255'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'turma_ids' => ['nullable', 'array'],
            'turma_ids.*' => ['integer', 'distinct', 'exists:turmas,id'],
        ]);
    }
}
