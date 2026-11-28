<?php

namespace iEducar\Packages\BuritiEventosFormacao\Http\Controllers;

use iEducar\Packages\BuritiEventosFormacao\Services\AvaliacaoEvento;
use iEducar\Packages\BuritiEventosFormacao\Services\CertificacoesResumo;
use iEducar\Packages\BuritiEventosFormacao\Services\CertificadoEmissor;
use iEducar\Packages\BuritiEventosFormacao\Services\CertificadoModelo;
use iEducar\Packages\BuritiEventosFormacao\Services\CertificadoNotificacao;
use iEducar\Packages\BuritiEventosFormacao\Services\FeiraTrabalho;
use iEducar\Packages\BuritiEventosFormacao\Services\PresencaCodigoBarras;
use iEducar\Packages\BuritiEventosFormacao\Services\EventoInscricao;
use iEducar\Packages\BuritiEventosFormacao\Support\EventoPublico;
use iEducar\Packages\BuritiEventosFormacao\Support\PocRegistro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class EventosController extends Controller
{
    public function index(): View
    {
        $eventos = PocRegistro::listar('evento');
        $inscricoes = PocRegistro::listar('inscricao');
        $presencas = PocRegistro::listar('presenca');
        $certs = PocRegistro::listar('certificado');

        $vagas = 0;
        $inscritos = count($inscricoes);
        foreach ($eventos as $e) {
            $vagas += (int) ($e['payload']['vagas'] ?? 0);
        }

        return view('eventos::painel', [
            'kpis' => [
                ['rotulo' => 'Eventos', 'valor' => count($eventos), 'icone' => 'fa-calendar', 'tom' => 'var(--cor)'],
                ['rotulo' => 'Vagas', 'valor' => $vagas, 'icone' => 'fa-users', 'tom' => 'var(--destaque)'],
                ['rotulo' => 'Inscrições', 'valor' => $inscritos, 'icone' => 'fa-ticket', 'tom' => '#0e7490'],
                ['rotulo' => 'Presenças', 'valor' => count($presencas), 'icone' => 'fa-check-square-o', 'tom' => 'var(--ok)'],
                ['rotulo' => 'Certificados', 'valor' => count($certs), 'icone' => 'fa-certificate', 'tom' => 'var(--ambar)'],
            ],
            'atalhos' => [
                ['rotulo' => 'Novo evento', 'url' => '/eventos-formacao/eventos', 'icone' => 'fa-plus', 'meta' => 'Cadastro e portal'],
                ['rotulo' => 'Leitor de barras', 'url' => '/eventos-formacao/leitor', 'icone' => 'fa-barcode', 'meta' => 'Entrada / saída'],
                ['rotulo' => 'Certificados', 'url' => '/eventos-formacao/certificados', 'icone' => 'fa-certificate', 'meta' => 'Emissão + lote'],
                ['rotulo' => 'Feira / banca', 'url' => '/eventos-formacao/feira', 'icone' => 'fa-university', 'meta' => 'Trabalhos'],
                ['rotulo' => 'Gráficos', 'url' => '/eventos-formacao/graficos', 'icone' => 'fa-bar-chart', 'meta' => 'Certificações/ano'],
                ['rotulo' => 'Portal público', 'url' => '/eventos-formacao/portal', 'icone' => 'fa-external-link', 'meta' => 'Sem login'],
            ],
            'destaques' => [
                [
                    'titulo' => count($eventos) ? 'Agenda ativa' : 'Comece cadastrando um evento',
                    'meta' => $inscritos.' inscrição(ões) · '.count($certs).' certificado(s)',
                    'icone' => 'fa-calendar',
                    'tom' => 'var(--cor)',
                    'corpo' => 'Pipeline: presença → avaliação → certificado (PDF + LibreSign) → validação pública.',
                ],
            ],
            'analise' => array_map(static function (array $e): array {
                $p = $e['payload'];

                return [
                    'titulo' => $e['titulo'],
                    'meta' => ($p['local'] ?? '—').' · '.($p['inicio'] ?? '—'),
                    'corpo' => (int) ($p['vagas'] ?? 0).' vagas · CH '.($p['carga_horaria'] ?? '—'),
                    'badge' => (string) ($p['status'] ?? 'rascunho'),
                    'badge_tom' => ($p['status'] ?? '') === 'aberto' ? 'ok' : 'warn',
                    'url' => '/eventos-formacao/eventos',
                ];
            }, array_slice($eventos, 0, 6)),
            'analiseTitulo' => 'Últimos eventos',
            'fluxoTitulo' => 'Fluxo do módulo',
            'resumo' => 'Cadastre → inscrição → presença/leitor → avaliação → certificados (PDF/LibreSign) → validar.',
        ]);
    }

    public function eventos(): View
    {
        $registros = array_map(static function (array $e): array {
            $e['links_publicos'] = [
                'inscricao' => EventoPublico::urlInscricao($e),
                'presenca' => EventoPublico::urlPresenca($e),
                'certificado' => EventoPublico::urlCertificado($e),
            ];
            $e['vagas_restantes'] = EventoPublico::vagasRestantes($e);

            return $e;
        }, PocRegistro::listar('evento'));

        return view('eventos::eventos', [
            'registros' => $registros,
            'portalUrl' => url('/eventos-formacao/portal'),
        ]);
    }

    public function exportarEventos(Request $request): Response|RedirectResponse
    {
        $linhas = [];
        foreach (PocRegistro::listar('evento') as $r) {
            $p = $r['payload'];
            $linhas[] = [
                $r['id'] ?? '',
                (string) ($r['titulo'] ?? ''),
                (string) ($p['local'] ?? ''),
                (string) ($p['inicio'] ?? ''),
                (string) ($p['fim'] ?? ''),
                (int) ($p['vagas'] ?? 0),
                $p['carga_horaria'] ?? '',
                (string) ($p['status'] ?? ''),
                (string) ($p['publico'] ?? ''),
            ];
        }

        return \iEducar\Packages\BuritiExportacaoUnificada\Support\ExportacaoModulo::download(
            'Eventos de formação',
            ['ID', 'Título', 'Local', 'Início', 'Fim', 'Vagas', 'Carga horária', 'Status', 'Público'],
            $linhas,
            'Eventos e formação',
            strtolower(trim((string) $request->input('formato', 'pdf'))),
            null,
            null,
            'eventos-formacao',
        );
    }

    public function salvarEvento(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'titulo' => 'required|string|max:180',
            'local' => 'nullable|string|max:180',
            'inicio' => 'nullable|date',
            'fim' => 'nullable|date',
            'inscricao_inicio' => 'nullable|date',
            'carga_horaria' => 'nullable|numeric|min:0',
            'carga_ead' => 'nullable|numeric|min:0',
            'vagas' => 'nullable|integer|min:0',
            'status' => 'nullable|in:rascunho,aberto,encerrado',
            'publico' => 'nullable|in:servidor,externo,ambos',
            'inscricao_externa' => 'nullable|boolean',
            'certificado' => 'nullable|boolean',
            'programa' => 'nullable|string|max:500',
            'ministrantes' => 'nullable|string|max:500',
            'programacao' => 'nullable|string|max:2000',
            'certificado_modelo' => 'nullable|string|max:8000',
            'certificado_exige_conclusao' => 'nullable|boolean',
            'certificado_exige_avaliacao' => 'nullable|boolean',
            'notificar_comunidade' => 'nullable|boolean',
        ]);

        $titulo = (string) $dados['titulo'];
        $externa = $request->boolean('inscricao_externa');
        $payload = [
            'local' => $dados['local'] ?? null,
            'inicio' => $dados['inicio'] ?? null,
            'fim' => $dados['fim'] ?? null,
            'inscricao_inicio' => $dados['inscricao_inicio'] ?? null,
            'carga_horaria' => $dados['carga_horaria'] ?? null,
            'carga_ead' => $dados['carga_ead'] ?? null,
            'vagas' => (int) ($dados['vagas'] ?? 0),
            'status' => $dados['status'] ?? 'rascunho',
            'publico' => $dados['publico'] ?? 'ambos',
            'inscricao_externa' => $externa,
            'publico_token' => $externa ? EventoPublico::tokenNovo() : null,
            'certificado' => $request->boolean('certificado', true),
            'programa' => $dados['programa'] ?? null,
            'ministrantes' => $dados['ministrantes'] ?? null,
            'programacao' => $dados['programacao'] ?? null,
            'certificado_modelo' => $dados['certificado_modelo'] ?? null,
            'certificado_exige_conclusao' => $request->boolean('certificado_exige_conclusao', true),
            'certificado_exige_avaliacao' => $request->boolean('certificado_exige_avaliacao', true),
            'certificado_palestrante_exige_avaliacao' => true,
            'imprimir_programa_ministrante' => true,
        ];

        $id = PocRegistro::salvar('evento', $titulo, $payload['local'], $payload);

        $msg = 'Evento cadastrado.';
        if ($externa) {
            $msg .= ' Portal externo liberado.';
        }
        if ($request->boolean('notificar_comunidade')) {
            CertificadoNotificacao::eventoComunidade($titulo, $id);
            $msg .= ' Comunidade notificada.';
        }

        return redirect('/eventos-formacao/eventos')->with('ok', $msg);
    }

    public function inscricoes(): View
    {
        return view('eventos::inscricoes', [
            'eventos' => PocRegistro::listar('evento'),
            'registros' => PocRegistro::listar('inscricao'),
        ]);
    }

    public function salvarInscricao(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'evento_id' => 'required|integer',
            'nome' => 'required|string|max:180',
            'cpf' => 'nullable|string|max:14',
            'tipo' => 'nullable|in:servidor,externo',
        ]);

        $evento = PocRegistro::buscar((int) $dados['evento_id']);
        if ($evento === null || $evento['tipo'] !== 'evento') {
            return back()->with('erro', 'Evento não encontrado.');
        }

        $vagas = (int) ($evento['payload']['vagas'] ?? 0);
        $ja = collect(PocRegistro::listar('inscricao'))
            ->filter(static fn (array $i): bool => (int) ($i['payload']['evento_id'] ?? 0) === (int) $evento['id'])
            ->count();

        try {
            $ctrl = new EventoInscricao($vagas > 0 ? $vagas : PHP_INT_MAX, $ja);
            $ctrl->inscrever();
        } catch (\RuntimeException $e) {
            return back()->with('erro', $e->getMessage());
        }

        $cpf = EventoPublico::limparCpf($dados['cpf'] ?? '');
        $id = PocRegistro::salvar('inscricao', (string) $dados['nome'], $evento['titulo'], [
            'evento_id' => (int) $evento['id'],
            'evento' => $evento['titulo'],
            'cpf' => $cpf !== '' ? $cpf : null,
            'tipo' => $dados['tipo'] ?? 'servidor',
            'origem' => 'admin',
            'status' => 'confirmada',
            'protocolo' => null,
        ]);
        $protocolo = EventoPublico::protocolo($id);
        $insc = PocRegistro::buscar($id);
        if ($insc !== null) {
            $payload = $insc['payload'];
            $payload['protocolo'] = $protocolo;
            PocRegistro::atualizar($id, $payload, $insc['titulo'], $protocolo);
        }

        return redirect('/eventos-formacao/inscricoes')->with('ok', 'Inscrição registrada ('.$protocolo.').');
    }

    public function presenca(): View
    {
        return view('eventos::presenca', [
            'eventos' => PocRegistro::listar('evento'),
            'inscricoes' => PocRegistro::listar('inscricao'),
            'registros' => PocRegistro::listar('presenca'),
        ]);
    }

    public function salvarPresenca(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'inscricao_id' => 'required|integer',
            'percentual' => 'required|numeric|min:0|max:100',
            'situacao' => 'nullable|in:presente,ausente,parcial',
        ]);

        $insc = PocRegistro::buscar((int) $dados['inscricao_id']);
        if ($insc === null || $insc['tipo'] !== 'inscricao') {
            return back()->with('erro', 'Inscrição não encontrada.');
        }

        $pct = (float) $dados['percentual'];
        $min = (float) config('eventos.frequencia_minima_certificado', 75);
        PocRegistro::salvar('presenca', $insc['titulo'], $insc['payload']['evento'] ?? null, [
            'inscricao_id' => (int) $insc['id'],
            'evento_id' => (int) ($insc['payload']['evento_id'] ?? 0),
            'evento' => $insc['payload']['evento'] ?? null,
            'percentual' => $pct,
            'situacao' => $dados['situacao'] ?? ($pct >= $min ? 'presente' : 'parcial'),
        ]);

        return redirect('/eventos-formacao/presenca')->with('ok', 'Presença lançada.');
    }

    public function certificados(): View
    {
        $min = (float) config('eventos.frequencia_minima_certificado', 75);

        return view('eventos::certificados', [
            'minimo' => $min,
            'presencas' => PocRegistro::listar('presenca'),
            'registros' => PocRegistro::listar('certificado'),
            'tags' => CertificadoModelo::tagsDisponiveis(),
            'libresign' => class_exists(\iEducar\Packages\BuritiAssinaturaDigital\Services\AssinaturaOrquestrador::class),
        ]);
    }

    public function emitirCertificado(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'presenca_id' => 'required|integer',
            'signer_email' => 'nullable|email|max:120',
            'signer_nome' => 'nullable|string|max:120',
            'signer_cargo' => 'nullable|string|max:120',
            'enviar_libresign' => 'nullable|boolean',
        ]);
        $pres = PocRegistro::buscar((int) $dados['presenca_id']);
        if ($pres === null || $pres['tipo'] !== 'presenca') {
            return back()->with('erro', 'Presença não encontrada.');
        }
        $evento = PocRegistro::buscar((int) ($pres['payload']['evento_id'] ?? 0));
        if ($evento === null || $evento['tipo'] !== 'evento') {
            return back()->with('erro', 'Evento não encontrado.');
        }
        $insc = null;
        $inscId = (int) ($pres['payload']['inscricao_id'] ?? 0);
        if ($inscId > 0) {
            $insc = PocRegistro::buscar($inscId);
        }

        $signers = [];
        if (! empty($dados['signer_email'])) {
            $signers[] = [
                'email' => $dados['signer_email'],
                'displayName' => $dados['signer_nome'] ?? 'Autoridade emissora',
                'nome' => $dados['signer_nome'] ?? 'Autoridade emissora',
                'cargo' => $dados['signer_cargo'] ?? 'Secretaria de Educação',
            ];
        }

        $r = CertificadoEmissor::emitir(
            $evento,
            $pres,
            $insc,
            $signers,
            $request->boolean('enviar_libresign', true),
        );
        if (! $r['ok']) {
            return back()->with('erro', $r['motivo'] ?? 'Não foi possível emitir.');
        }

        return redirect('/eventos-formacao/certificados')
            ->with('ok', 'Certificado '.$r['codigo'].' emitido. Validação: '.$r['url_validacao']);
    }

    public function emitirCertificadoLote(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'presenca_ids' => 'required|array|min:1',
            'presenca_ids.*' => 'integer',
            'signer_email' => 'nullable|email|max:120',
            'signer_nome' => 'nullable|string|max:120',
            'signer_cargo' => 'nullable|string|max:120',
        ]);
        $signers = [];
        if (! empty($dados['signer_email'])) {
            $signers[] = [
                'email' => $dados['signer_email'],
                'displayName' => $dados['signer_nome'] ?? 'Autoridade emissora',
                'nome' => $dados['signer_nome'] ?? 'Autoridade emissora',
                'cargo' => $dados['signer_cargo'] ?? 'Secretaria de Educação',
            ];
        }
        $r = CertificadoEmissor::emitirLote($dados['presenca_ids'], $signers, true);
        $msg = $r['ok'].' certificado(s) emitido(s) em lote.';
        if ($r['falhas'] !== []) {
            $msg .= ' Falhas: '.implode('; ', array_slice($r['falhas'], 0, 5));
        }

        return redirect('/eventos-formacao/certificados')->with($r['ok'] > 0 ? 'ok' : 'erro', $msg);
    }

    public function baixarCertificadoPdf(Request $request): Response|RedirectResponse
    {
        $dados = $request->validate(['certificado_id' => 'required|integer']);
        $cert = PocRegistro::buscar((int) $dados['certificado_id']);
        if ($cert === null || $cert['tipo'] !== 'certificado') {
            return back()->with('erro', 'Certificado não encontrado.');
        }
        $texto = (string) ($cert['payload']['texto'] ?? $cert['payload']['codigo'] ?? '');
        $linhas = array_map(static fn (string $l): array => [$l], preg_split("/\r\n|\n|\r/", $texto) ?: [$texto]);

        return \iEducar\Packages\BuritiExportacaoUnificada\Support\ExportacaoModulo::download(
            'Certificado '.($cert['payload']['codigo'] ?? $cert['id']),
            ['Conteúdo'],
            $linhas,
            'Eventos e formação',
            'pdf',
            'Via '.($cert['payload']['via'] ?? '1').' · '.$cert['titulo'],
            null,
            'certificado-'.($cert['payload']['codigo'] ?? $cert['id']),
        );
    }

    public function declaracaoPresenca(Request $request): Response|RedirectResponse
    {
        $dados = $request->validate(['presenca_id' => 'required|integer']);
        $pres = PocRegistro::buscar((int) $dados['presenca_id']);
        if ($pres === null || $pres['tipo'] !== 'presenca') {
            return back()->with('erro', 'Presença não encontrada.');
        }
        $p = $pres['payload'];

        return \iEducar\Packages\BuritiExportacaoUnificada\Support\ExportacaoModulo::download(
            'Declaração de presença',
            ['Campo', 'Valor'],
            [
                ['Participante', $pres['titulo']],
                ['Evento', (string) ($p['evento'] ?? '')],
                ['Frequência', ($p['percentual'] ?? 0).'%'],
                ['Situação', (string) ($p['situacao'] ?? '')],
            ],
            'Eventos e formação',
            'pdf',
            null,
            null,
            'declaracao-presenca-'.$pres['id'],
        );
    }

    public function modelos(): View
    {
        $modeloGlobal = null;
        foreach (PocRegistro::listar('modelo_certificado') as $m) {
            $modeloGlobal = $m;
            break;
        }

        return view('eventos::modelos', [
            'tags' => CertificadoModelo::tagsDisponiveis(),
            'padrao' => CertificadoModelo::padrao(),
            'modelo' => $modeloGlobal,
            'preview' => CertificadoModelo::renderizar(
                $modeloGlobal['payload']['texto'] ?? null,
                [
                    'nome' => 'Maria Exemplo',
                    'documento' => '000.000.000-00',
                    'evento' => 'Formação Continuada',
                    'programa' => 'Letramento',
                    'ministrantes' => 'Prof. João',
                    'carga_horaria' => '8',
                    'local' => 'SME',
                    'periodo' => '01/01 a 02/01',
                    'codigo' => 'CERT-1-1-abcd1234',
                    'via' => '1',
                    'url_validacao' => url('/eventos-formacao/portal/validar/CERT-1-1-abcd1234'),
                    'frequencia' => '100',
                    'emitido_em' => now()->format('d/m/Y H:i'),
                    'municipio' => config('legacy.app.entity.name') ?: 'Rede municipal',
                ]
            ),
        ]);
    }

    public function salvarModelo(Request $request): RedirectResponse
    {
        $dados = $request->validate(['texto' => 'required|string|max:8000']);
        foreach (PocRegistro::listar('modelo_certificado') as $m) {
            PocRegistro::atualizar((int) $m['id'], ['texto' => $dados['texto']], 'Modelo padrão');

            return redirect('/eventos-formacao/modelos')->with('ok', 'Modelo atualizado.');
        }
        PocRegistro::salvar('modelo_certificado', 'Modelo padrão', null, ['texto' => $dados['texto']]);

        return redirect('/eventos-formacao/modelos')->with('ok', 'Modelo salvo.');
    }

    public function avaliacao(): View
    {
        return view('eventos::avaliacao', [
            'eventos' => PocRegistro::listar('evento'),
            'inscricoes' => PocRegistro::listar('inscricao'),
            'perguntas' => AvaliacaoEvento::perguntasPadrao(),
            'registros' => PocRegistro::listar('avaliacao'),
        ]);
    }

    public function salvarAvaliacao(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'evento_id' => 'required|integer',
            'inscricao_id' => 'nullable|integer',
            'papel' => 'nullable|in:participante,palestrante',
            'respostas' => 'required|array',
        ]);
        $perguntas = AvaliacaoEvento::perguntasPadrao();
        $v = AvaliacaoEvento::validarRespostas($perguntas, $dados['respostas']);
        if (! $v['ok']) {
            return back()->with('erro', $v['motivo']);
        }
        $evento = PocRegistro::buscar((int) $dados['evento_id']);
        if ($evento === null || $evento['tipo'] !== 'evento') {
            return back()->with('erro', 'Evento não encontrado.');
        }
        PocRegistro::salvar('avaliacao', $evento['titulo'], $dados['papel'] ?? 'participante', [
            'evento_id' => (int) $evento['id'],
            'inscricao_id' => (int) ($dados['inscricao_id'] ?? 0) ?: null,
            'papel' => $dados['papel'] ?? 'participante',
            'perguntas' => $perguntas,
            'respostas' => $dados['respostas'],
            'respondido_em' => now()->toDateTimeString(),
        ]);

        return redirect('/eventos-formacao/avaliacao')->with('ok', 'Avaliação registrada.');
    }

    public function feira(): View
    {
        return view('eventos::feira', [
            'eventos' => PocRegistro::listar('evento'),
            'registros' => PocRegistro::listar('feira_trabalho'),
        ]);
    }

    public function salvarFeira(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'evento_id' => 'required|integer',
            'titulo' => 'required|string|max:200',
            'orientadores' => 'required|string|max:1000',
            'alunos' => 'required|string|max:1000',
            'banca' => 'nullable|string|max:1000',
        ]);
        $split = static fn (string $s): array => array_values(array_filter(array_map('trim', preg_split('/[,;\n]+/', $s) ?: [])));
        $m = FeiraTrabalho::montar(
            $dados['titulo'],
            (int) $dados['evento_id'],
            $split($dados['orientadores']),
            $split($dados['alunos']),
            $split((string) ($dados['banca'] ?? '')),
        );
        if (! $m['ok']) {
            return back()->with('erro', $m['motivo']);
        }
        $evento = PocRegistro::buscar((int) $dados['evento_id']);
        PocRegistro::salvar('feira_trabalho', $dados['titulo'], $evento['titulo'] ?? null, $m['payload']);

        return redirect('/eventos-formacao/feira')->with('ok', 'Trabalho da feira cadastrado.');
    }

    public function graficos(Request $request): View
    {
        $ano = (int) $request->input('ano', date('Y'));
        $resumo = CertificacoesResumo::porAno(
            $ano,
            PocRegistro::listar('evento'),
            PocRegistro::listar('inscricao'),
            PocRegistro::listar('certificado'),
        );

        return view('eventos::graficos', [
            'ano' => $ano,
            'resumo' => $resumo,
        ]);
    }

    public function leitor(): View
    {
        return view('eventos::leitor', [
            'eventos' => PocRegistro::listar('evento'),
            'registros' => PocRegistro::listar('presenca'),
        ]);
    }

    public function salvarLeitor(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'evento_id' => 'required|integer',
            'codigo' => 'required|string|max:64',
            'sentido' => 'required|in:entrada,saida',
        ]);
        $evento = PocRegistro::buscar((int) $dados['evento_id']);
        if ($evento === null || $evento['tipo'] !== 'evento') {
            return back()->with('erro', 'Evento não encontrado.');
        }
        $codigo = PresencaCodigoBarras::normalizarCodigo($dados['codigo']);
        $insc = null;
        foreach (PocRegistro::listar('inscricao') as $i) {
            if ((int) ($i['payload']['evento_id'] ?? 0) !== (int) $evento['id']) {
                continue;
            }
            if (PresencaCodigoBarras::casaComInscricao($codigo, $i['payload'], $i['meta'])) {
                $insc = $i;
                break;
            }
        }
        if ($insc === null) {
            return back()->with('erro', 'Nenhuma inscrição corresponde ao código lido.');
        }

        $entrada = null;
        $saida = null;
        $presId = null;
        foreach (PocRegistro::listar('presenca') as $p) {
            if ((int) ($p['payload']['inscricao_id'] ?? 0) === (int) $insc['id']) {
                $presId = (int) $p['id'];
                $entrada = $p['payload']['entrada'] ?? null;
                $saida = $p['payload']['saida'] ?? null;
                break;
            }
        }
        $calc = PresencaCodigoBarras::aplicarLeitura($dados['sentido'], $entrada, $saida);
        $payload = [
            'inscricao_id' => (int) $insc['id'],
            'evento_id' => (int) $evento['id'],
            'evento' => $evento['titulo'],
            'percentual' => $calc['percentual'],
            'situacao' => $calc['situacao'],
            'entrada' => $calc['entrada'],
            'saida' => $calc['saida'],
            'origem' => 'codigo_barras',
            'ultimo_codigo' => $codigo,
            'lancado_em' => now()->toDateTimeString(),
        ];
        if ($presId !== null) {
            PocRegistro::atualizar($presId, $payload);
        } else {
            PocRegistro::salvar('presenca', $insc['titulo'], $evento['titulo'], $payload);
        }

        return redirect('/eventos-formacao/leitor')->with(
            'ok',
            strtoupper($dados['sentido']).' registrada para '.$insc['titulo'].' ('.$calc['situacao'].', '.$calc['percentual'].'%).'
        );
    }
}
