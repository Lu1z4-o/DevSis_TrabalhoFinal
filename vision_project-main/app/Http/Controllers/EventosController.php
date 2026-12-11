<?php

namespace App\Http\Controllers;

use App\Models\Eventos;
use App\Models\InscricaoEvento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventosController extends Controller
{
    /**
     * Listagem de eventos culturais.
     */
    public function index(): View
    {
        $dados = Eventos::withCount('inscricoes')->orderBy('inicio_em')->get();

        return view('eventos.list', compact('dados'));
    }

    /**
     * Formulário de novo evento.
     */
    public function create(): View
    {
        $data = new Eventos;

        return view('eventos.form', compact('data'));
    }

    /**
     * Cadastro de evento com limite de participantes e upload de imagem.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'descricao' => ['nullable', 'string'],
            'inicio_em' => ['required', 'date'],
            'fim_em' => ['nullable', 'date', 'after_or_equal:inicio_em'],
            'local' => ['required', 'string', 'max:100'],
            'limite_participantes' => ['required', 'integer', 'min:1', 'max:1000'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('imagem')) {
            $validated['imagem'] = $request->file('imagem')->store('eventos', 'public');
        }

        Eventos::create($validated);

        return redirect()->route('evento.index')->with('success', 'Evento cultural cadastrado com sucesso.');
    }

    /**
     * Formulário de edição de evento.
     */
    public function edit(Eventos $evento): View
    {
        $data = $evento;

        return view('eventos.form', compact('data'));
    }

    /**
     * Atualização de evento e substituição da imagem se enviada.
     */
    public function update(Request $request, Eventos $evento): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
            'descricao' => ['nullable', 'string'],
            'inicio_em' => ['required', 'date'],
            'fim_em' => ['nullable', 'date', 'after_or_equal:inicio_em'],
            'local' => ['required', 'string', 'max:100'],
            'limite_participantes' => ['required', 'integer', 'min:1', 'max:1000'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('imagem')) {
            $imagemAnterior = $evento->imagem;
            $validated['imagem'] = $request->file('imagem')->store('eventos', 'public');
            $evento->update($validated);

            if ($imagemAnterior && Storage::disk('public')->exists($imagemAnterior)) {
                Storage::disk('public')->delete($imagemAnterior);
            }
        } else {
            unset($validated['imagem']);
            $evento->update($validated);
        }

        return redirect()->route('evento.index')->with('success', 'Evento cultural atualizado com sucesso.');
    }

    /**
     * Exclusão de evento e remoção da imagem armazenada.
     */
    public function destroy(Eventos $evento): RedirectResponse
    {
        if ($evento->imagem && Storage::disk('public')->exists($evento->imagem)) {
            Storage::disk('public')->delete($evento->imagem);
        }

        $evento->delete();

        return redirect()->route('evento.index')->with('success', 'Evento removido com sucesso.');
    }

    /**
     * Busca de eventos por filtros.
     */
    public function search(Request $request): View
    {
        $validated = $request->validate([
            'tipo' => ['required', Rule::in(['titulo', 'local'])],
            'valor' => ['nullable', 'string', 'max:255'],
        ]);

        $valor = trim($validated['valor'] ?? '');
        $query = Eventos::withCount('inscricoes');

        if ($valor !== '') {
            $query->where($validated['tipo'], 'like', "%{$valor}%");
        }

        $dados = $query->orderBy('inicio_em')->get();

        return view('eventos.list', compact('dados'));
    }

    /**
     * Tela de inscrição do aluno no evento cultural.
     */
    public function inscricao(Eventos $evento): View
    {
        $evento->load('inscricoes');

        return view('eventos.inscricao', compact('evento'));
    }

    /**
     * Salvar inscrição do aluno com validação de vagas, convidados e restrições.
     */
    public function salvarInscricao(Request $request, Eventos $evento): RedirectResponse
    {
        $validated = $request->validate([
            'nome_aluno' => ['required', 'string', 'max:150'],
            'email_aluno' => ['required', 'email', 'max:255'],
            'convidados_extras' => ['required', 'integer', 'min:0', 'max:5'],
            'restricoes_alimentares' => ['nullable', 'string', 'max:255'],
        ]);

        $vagasOcupadas = $evento->inscricoes()->count() + (int) $evento->inscricoes()->sum('convidados_extras');
        $novasVagas = 1 + (int) $validated['convidados_extras'];

        if (($vagasOcupadas + $novasVagas) > $evento->limite_participantes) {
            return back()->withInput()->with('error', 'Desculpe, o evento não possui vagas suficientes disponíveis para você e seus convidados.');
        }

        $validated['evento_id'] = $evento->id;
        $validated['confirmado'] = true;

        InscricaoEvento::create($validated);

        return redirect()->route('evento.index')->with('success', 'Inscrição no evento realizada e confirmada com sucesso!');
    }
}
