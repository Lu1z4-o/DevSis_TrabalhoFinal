<?php

namespace App\Http\Controllers;

use App\Models\Aulas;
use App\Models\Aviso;
use App\Models\Professor;
use App\Models\Turmas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Validator as ValidationValidator;
use Illuminate\View\View;

class AulasController extends Controller
{
    /**
     * Faixas de horário válidas por turno da turma.
     *
     * @var array<string, array{label: string, inicio: string, fim: string}>
     */
    private const FAIXAS_TURNO = [
        'manha' => ['label' => 'Manhã', 'inicio' => '06:00', 'fim' => '12:00'],
        'tarde' => ['label' => 'Tarde', 'inicio' => '12:00', 'fim' => '18:00'],
        'noite' => ['label' => 'Noite', 'inicio' => '18:00', 'fim' => '23:00'],
        'integral' => ['label' => 'Integral', 'inicio' => '06:00', 'fim' => '23:00'],
    ];

    /**
     * Calendário geral de aulas e salas ou personalizado por professor.
     */
    public function index(Request $request): View
    {
        $professorId = $request->query('professor_id');
        $busca = trim((string) $request->query('busca', ''));
        $query = Aulas::with(['turma', 'professor', 'professorSubstituto']);

        if ($professorId) {
            $query->where(function ($q) use ($professorId) {
                $q->where('professor_id', $professorId)
                    ->orWhere('professor_substituto_id', $professorId);
            });
        }

        if ($busca !== '') {
            $query->where(function ($q) use ($busca) {
                $q->where('titulo', 'like', "%{$busca}%")
                    ->orWhere('sala', 'like', "%{$busca}%")
                    ->orWhereHas('turma', fn ($tq) => $tq->where('nome', 'like', "%{$busca}%"));
            });
        }

        $dados = $query->orderBy('data_hora')->orderBy('horario_inicio')->get();
        $professores = Professor::orderBy('name')->get();

        return view('aulas.list', compact('dados', 'professores', 'professorId', 'busca'));
    }

    /**
     * Formulário de agendamento de aula e alocação de sala física.
     */
    public function create(): View
    {
        $data = new Aulas;
        $turmas = Turmas::orderBy('nome')->get();
        $professores = Professor::orderBy('name')->get();

        return view('aulas.form', compact('data', 'turmas', 'professores'));
    }

    /**
     * Salva aula com validação para impedir inconsistências de período, choque de horários ou salas duplicadas.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAula($request);

        if ($conflito = $this->verificarConflitos($validated)) {
            return back()->withInput()->with('error', $conflito);
        }

        Aulas::create($validated);

        return redirect()->route('aula.index')->with('success', 'Aula alocada com sucesso no calendário geral sem choques de horário ou sala.');
    }

    /**
     * Formulário de edição ou alteração de aula.
     */
    public function edit(Aulas $aula): View
    {
        $data = $aula;
        $turmas = Turmas::orderBy('nome')->get();
        $professores = Professor::orderBy('name')->get();

        return view('aulas.form', compact('data', 'turmas', 'professores'));
    }

    /**
     * Atualização de aula com notificação ao mural se houver alteração de conteúdo ou imprevistos.
     */
    public function update(Request $request, Aulas $aula): RedirectResponse
    {
        $validated = $this->validateAula($request, true);

        if ($conflito = $this->verificarConflitos($validated, $aula->id)) {
            return back()->withInput()->with('error', $conflito);
        }

        $aula->update($validated);

        // : Notificar mural de avisos do aluno caso haja alteração de conteúdo ou imprevisto
        if (! empty($validated['alteracao_conteudo'])) {
            Aviso::create([
                'titulo' => 'Alteração na Aula de '.$aula->titulo,
                'conteudo' => 'O professor registrou a seguinte alteração de aula/conteúdo: '.$validated['alteracao_conteudo'],
                'tipo' => 'aula_alterada',
                'autor' => $aula->professor?->name ?? 'Professor',
                'turma_id' => $aula->turma_id,
            ]);
        }

        return redirect()->route('aula.index')->with('success', 'Aula atualizada com sucesso no calendário de aulas.');
    }

    /**
     * Valida os dados da aula, incluindo consistência entre horário de início/fim e o período (turno) da turma.
     *
     * @return array<string, mixed>
     */
    private function validateAula(Request $request, bool $isUpdate = false): array
    {
        $rules = [
            'titulo' => ['required', 'string', 'max:150'],
            'turma_id' => ['required', 'integer', 'exists:turmas,id'],
            'professor_id' => ['required', 'integer', 'exists:professors,id'],
            'sala' => ['required', 'string', 'max:50'],
            'data_hora' => ['required', 'date'],
            'horario_inicio' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/'],
            'horario_fim' => ['required', 'regex:/^\d{2}:\d{2}(:\d{2})?$/', 'after:horario_inicio'],
            'descricao' => ['nullable', 'string'],
        ];

        if ($isUpdate) {
            $rules['alteracao_conteudo'] = ['nullable', 'string'];
            $rules['professor_substituto_id'] = ['nullable', 'integer', 'exists:professors,id'];
        }

        $messages = [
            'titulo.required' => 'Informe o idioma ou tema da aula.',
            'turma_id.required' => 'Selecione a turma alocada.',
            'turma_id.exists' => 'A turma selecionada não foi encontrada.',
            'professor_id.required' => 'Selecione o professor titular.',
            'professor_id.exists' => 'O professor selecionado não foi encontrado.',
            'sala.required' => 'Informe a sala física da aula.',
            'data_hora.required' => 'Informe a data da aula.',
            'data_hora.date' => 'Informe uma data válida para a aula.',
            'horario_inicio.required' => 'Informe o horário de início da aula.',
            'horario_inicio.regex' => 'Informe um horário de início válido (HH:MM).',
            'horario_fim.required' => 'Informe o horário de término da aula.',
            'horario_fim.regex' => 'Informe um horário de término válido (HH:MM).',
            'horario_fim.after' => 'Inconsistência de período: o horário de término deve ser posterior ao horário de início.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        $validator->after(function (ValidationValidator $validator) use ($request): void {
            $turmaId = $request->input('turma_id');
            $inicioRaw = (string) $request->input('horario_inicio', '');
            $fimRaw = (string) $request->input('horario_fim', '');

            if (! $turmaId || $inicioRaw === '' || $fimRaw === '') {
                return;
            }

            $inicio = substr($inicioRaw, 0, 5);
            $fim = substr($fimRaw, 0, 5);

            $turma = Turmas::find($turmaId);
            if (! $turma || ! $turma->turno) {
                return;
            }

            $turnoKey = strtolower(trim($turma->turno));
            $faixa = self::FAIXAS_TURNO[$turnoKey] ?? null;

            if (! $faixa) {
                return;
            }

            $inicioFora = $inicio < $faixa['inicio'] || $inicio > $faixa['fim'];
            $fimFora = $fim < $faixa['inicio'] || $fim > $faixa['fim'];

            if ($inicioFora || $fimFora) {
                $validator->errors()->add(
                    'horario_inicio',
                    sprintf(
                        'Inconsistência com o período da turma: a turma "%s" é do turno %s (%s às %s), mas o horário informado (%s às %s) está fora desse período.',
                        $turma->nome,
                        $faixa['label'],
                        $faixa['inicio'],
                        $faixa['fim'],
                        $inicio,
                        $fim
                    )
                );
            }
        });

        return $validator->validate();
    }

    /**
     * Verifica choques de sala física e de professor no mesmo dia e intervalo de horários.
     *
     * @param  array<string, mixed>  $validated
     */
    private function verificarConflitos(array $validated, ?int $ignorarAulaId = null): ?string
    {
        $dataAula = date('Y-m-d', strtotime((string) $validated['data_hora']));
        $novoInicio = substr((string) $validated['horario_inicio'], 0, 5);
        $novoFim = substr((string) $validated['horario_fim'], 0, 5);

        $aulasDoDia = Aulas::whereDate('data_hora', $dataAula)
            ->when($ignorarAulaId, fn ($query) => $query->where('id', '!=', $ignorarAulaId))
            ->get();

        $choqueSala = $aulasDoDia->contains(function (Aulas $aulaExistente) use ($validated, $novoInicio, $novoFim): bool {
            if ($aulaExistente->sala !== $validated['sala']) {
                return false;
            }

            return $this->horariosSobrepostos(
                substr((string) $aulaExistente->horario_inicio, 0, 5),
                substr((string) $aulaExistente->horario_fim, 0, 5),
                $novoInicio,
                $novoFim
            );
        });

        if ($choqueSala) {
            return 'Conflito de Sala: A '.$validated['sala'].' já está ocupada neste mesmo dia e horário por outra turma.';
        }

        $choqueProfessor = $aulasDoDia->contains(function (Aulas $aulaExistente) use ($validated, $novoInicio, $novoFim): bool {
            if ((int) $aulaExistente->professor_id !== (int) $validated['professor_id']) {
                return false;
            }

            return $this->horariosSobrepostos(
                substr((string) $aulaExistente->horario_inicio, 0, 5),
                substr((string) $aulaExistente->horario_fim, 0, 5),
                $novoInicio,
                $novoFim
            );
        });

        if ($choqueProfessor) {
            return 'Conflito de Horário: Este professor já possui outra aula agendada no mesmo horário.';
        }

        return null;
    }

    /**
     * Indica se dois intervalos de horários [inicio, fim) se sobrepõem.
     */
    private function horariosSobrepostos(string $inicioA, string $fimA, string $inicioB, string $fimB): bool
    {
        return $inicioA < $fimB && $fimA > $inicioB;
    }

    /**
     * Exclusão de aula alocada.
     */
    public function destroy(Aulas $aula): RedirectResponse
    {
        $aula->delete();

        return redirect()->route('aula.index')->with('success', 'Aula removida do calendário.');
    }

    /**
     * Registro rápido de substituição de professores para cobertura de falta.
     */
    public function substituirProfessor(Request $request, Aulas $aula): RedirectResponse
    {
        $validated = $request->validate([
            'professor_substituto_id' => ['required', 'integer', 'exists:professors,id', 'different:'.$aula->professor_id],
        ]);

        $substituto = Professor::findOrFail($validated['professor_substituto_id']);

        $aula->update([
            'professor_substituto_id' => $substituto->id,
        ]);

        // Gera notícia no mural
        Aviso::create([
            'titulo' => 'Substituição de Professor na Aula de '.$aula->titulo,
            'conteudo' => 'Informamos que o(a) '.$substituto->name.' assumirá a regência da aula do dia '.$aula->data_hora->format('d/m/Y').' em substituição ao professor titular.',
            'tipo' => 'aula_alterada',
            'autor' => 'Coordenação de Idiomas',
            'turma_id' => $aula->turma_id,
        ]);

        return redirect()->back()->with('success', 'Substituição registrada com sucesso! Professor substituto: '.$substituto->name.'.');
    }
}
