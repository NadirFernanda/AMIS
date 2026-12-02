<?php

namespace App\Http\Controllers;

use App\Models\Mensagem;
use App\Support\NewMessageNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CrushingQuestionnaireController extends Controller
{
    public function create(): View
    {
        return view('pages.crushing-questionnaire');
    }

    public function store(Request $request, NewMessageNotifier $notifier): RedirectResponse
    {
        $validated = $request->validate([
            'company' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:40'],
            'company_location' => ['nullable', 'string', 'max:150'],
            'project_location' => ['nullable', 'string', 'max:150'],
            'project_type' => ['nullable', Rule::in(['novo', 'expansao', 'modernizacao'])],
            'support' => ['nullable', 'array', 'max:6'],
            'support.*' => [Rule::in(['consultoria', 'projeto', 'equipamento', 'manutencao', 'construcao', 'outro'])],
            'stage' => ['nullable', Rule::in(['estudo', 'projeto', 'construcao', 'operacao'])],
            'objective' => ['required', 'string', 'min:10', 'max:2000'],
            'material' => ['required', 'string', 'max:150'],
            'feed_size_mm' => ['nullable', 'numeric', 'min:0', 'max:10000'],
            'moisture_pct' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'abrasiveness' => ['nullable', 'string', 'max:150'],
            'feed_distribution' => ['nullable', 'string', 'max:1000'],
            'target_fractions' => ['nullable', 'string', 'max:1000'],
            'product_quality' => ['nullable', 'string', 'max:500'],
            'capacity_t_h' => ['nullable', 'numeric', 'gt:0', 'max:1000000'],
            'days_year' => ['nullable', 'integer', 'between:1,366'],
            'shifts_day' => ['nullable', 'integer', 'between:1,4'],
            'hours_shift' => ['nullable', 'numeric', 'gt:0', 'max:24'],
            'configuration' => ['nullable', Rule::in(['fixa', 'movel', 'semimovel', 'indefinida'])],
            'power_source' => ['nullable', 'string', 'max:150'],
            'environment' => ['nullable', 'string', 'max:500'],
            'existing_equipment' => ['nullable', 'string', 'max:500'],
            'other_requirements' => ['nullable', 'string', 'max:1000'],
        ]);

        $fields = [
            'phone' => 'Telefone',
            'company_location' => 'Localização da empresa',
            'project_location' => 'Local do projeto',
            'project_type' => 'Tipo de projeto',
            'stage' => 'Fase atual',
            'objective' => 'Objetivo / problema',
            'material' => 'Material',
            'feed_size_mm' => 'Granulometria máxima de entrada (mm)',
            'moisture_pct' => 'Humidade (%)',
            'abrasiveness' => 'Abrasividade',
            'feed_distribution' => 'Distribuição granulométrica de entrada',
            'target_fractions' => 'Frações pretendidas',
            'product_quality' => 'Qualidade pretendida',
            'capacity_t_h' => 'Capacidade requerida (t/h)',
            'days_year' => 'Dias de operação por ano',
            'shifts_day' => 'Turnos por dia',
            'hours_shift' => 'Horas por turno',
            'configuration' => 'Configuração',
            'power_source' => 'Fonte de energia',
            'environment' => 'Condições ambientais e do local',
            'existing_equipment' => 'Equipamentos existentes',
            'other_requirements' => 'Outros requisitos',
        ];

        $lines = ['QUESTIONÁRIO TÉCNICO — BRITAGEM E CRIVAGEM'];
        if (! empty($validated['support'])) {
            $support = array_map(fn (string $value) => trans("questionnaire.options.support.$value", [], 'pt'), $validated['support']);
            $lines[] = 'Apoio pretendido: ' . implode(', ', $support);
        }
        foreach ($fields as $key => $label) {
            if (isset($validated[$key]) && $validated[$key] !== '') {
                $value = in_array($key, ['project_type', 'stage', 'configuration'], true)
                    ? trans("questionnaire.options.$key.{$validated[$key]}", [], 'pt')
                    : $validated[$key];
                $lines[] = "$label: $value";
            }
        }

        $mensagem = Mensagem::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'empresa' => $validated['company'],
            'subject' => 'britagem_crivagem',
            'message' => implode("\n\n", $lines),
        ]);

        $notifier->send($mensagem);

        return redirect()->route('questionnaire.crushing')
            ->with('success', __('questionnaire.success'));
    }
}
