#!/usr/bin/env php
<?php
declare(strict_types=1);

$root = dirname(__DIR__).'/src/Services';
foreach ([
    'EventoInscricao.php',
    'CertificadoPresenca.php',
    'CertificadoModelo.php',
    'CertificadoLiberacao.php',
    'AvaliacaoEvento.php',
    'PresencaCodigoBarras.php',
    'FeiraTrabalho.php',
    'CertificacoesResumo.php',
] as $f) {
    require $root.'/'.$f;
}

$ok = 0;
$fail = 0;
$assert = static function (bool $c, string $m) use (&$ok, &$fail): void {
    echo ($c ? '  OK  ' : ' FAIL ').$m."\n";
    $c ? $ok++ : $fail++;
};

$e = new \iEducar\Packages\BuritiEventosFormacao\Services\EventoInscricao(2);
$e->inscrever();
$e->inscrever();
$assert($e->podeInscrever() === false, 'evento lotado');
$assert(\iEducar\Packages\BuritiEventosFormacao\Services\CertificadoPresenca::elegivel(80) === true, 'certificado elegível');
$assert(\iEducar\Packages\BuritiEventosFormacao\Services\CertificadoPresenca::elegivel(70) === false, 'certificado abaixo do mínimo');
$assert(str_starts_with(\iEducar\Packages\BuritiEventosFormacao\Services\CertificadoPresenca::codigo(1, 2), 'CERT-'), 'código certificado');

$txt = \iEducar\Packages\BuritiEventosFormacao\Services\CertificadoModelo::renderizar(
    'Olá {{nome}} — {{codigo}}',
    ['nome' => 'Ana', 'codigo' => 'CERT-1']
);
$assert($txt === 'Olá Ana — CERT-1', 'modelo tags');
$assert(count(\iEducar\Packages\BuritiEventosFormacao\Services\CertificadoModelo::tagsDisponiveis()) >= 10, 'tags disponíveis');

$libOk = \iEducar\Packages\BuritiEventosFormacao\Services\CertificadoLiberacao::avaliar(
    ['status' => 'encerrado', 'certificado_exige_conclusao' => true, 'certificado_exige_avaliacao' => true],
    80,
    true,
    75
);
$assert($libOk['ok'] === true, 'liberação ok com conclusão+avaliação+freq');
$libFreq = \iEducar\Packages\BuritiEventosFormacao\Services\CertificadoLiberacao::avaliar(
    ['status' => 'encerrado'],
    50,
    true,
    75
);
$assert($libFreq['ok'] === false, 'bloqueia frequência baixa');
$libAva = \iEducar\Packages\BuritiEventosFormacao\Services\CertificadoLiberacao::avaliar(
    ['status' => 'encerrado', 'certificado_exige_avaliacao' => true],
    90,
    false,
    75
);
$assert($libAva['ok'] === false, 'bloqueia sem avaliação');
$libAberto = \iEducar\Packages\BuritiEventosFormacao\Services\CertificadoLiberacao::avaliar(
    ['status' => 'aberto', 'certificado_exige_conclusao' => true],
    90,
    true,
    75
);
$assert($libAberto['ok'] === false, 'bloqueia evento aberto');

$perg = \iEducar\Packages\BuritiEventosFormacao\Services\AvaliacaoEvento::perguntasPadrao();
$assert(count($perg) === 3 && count($perg[0]['opcoes']) <= 5, 'perguntas padrão ≤5 opções');
$v = \iEducar\Packages\BuritiEventosFormacao\Services\AvaliacaoEvento::validarRespostas($perg, [
    'conteudo' => 'Bom',
    'organizacao' => 'Bom',
    'recomendaria' => 'Sim',
]);
$assert($v['ok'] === true, 'avaliação válida');

$cod = \iEducar\Packages\BuritiEventosFormacao\Services\PresencaCodigoBarras::normalizarCodigo('123.456.789-09');
$assert($cod === '12345678909', 'código barras CPF');
$assert(\iEducar\Packages\BuritiEventosFormacao\Services\PresencaCodigoBarras::casaComInscricao(
    'ABC-1',
    ['protocolo' => 'ABC-1', 'cpf' => ''],
    'ABC-1'
) === true, 'casa protocolo');
$calc = \iEducar\Packages\BuritiEventosFormacao\Services\PresencaCodigoBarras::aplicarLeitura('entrada', null, null, '2026-01-01T08:00:00');
$assert($calc['situacao'] === 'parcial' && $calc['percentual'] === 50.0, 'entrada parcial');
$calc2 = \iEducar\Packages\BuritiEventosFormacao\Services\PresencaCodigoBarras::aplicarLeitura('saida', $calc['entrada'], null, '2026-01-01T12:00:00');
$assert($calc2['situacao'] === 'presente' && $calc2['percentual'] === 100.0, 'entrada+saída presente');

$feira = \iEducar\Packages\BuritiEventosFormacao\Services\FeiraTrabalho::montar(
    'Robótica',
    1,
    ['Prof. A'],
    ['Aluno 1', 'Aluno 2'],
    ['Avaliador X']
);
$assert($feira['ok'] === true && count($feira['payload']['alunos']) === 2, 'feira trabalho');

$ano = (int) date('Y');
$resumo = \iEducar\Packages\BuritiEventosFormacao\Services\CertificacoesResumo::porAno(
    $ano,
    [['tipo' => 'evento', 'payload' => ['carga_horaria' => 8, 'vagas' => 30], 'created_at' => $ano.'-01-01']],
    [['tipo' => 'inscricao', 'payload' => ['tipo' => 'externo'], 'created_at' => $ano.'-02-01']],
    [['tipo' => 'certificado', 'payload' => ['origem' => 'portal', 'emitido_em' => $ano.'-03-01 10:00:00'], 'created_at' => $ano.'-03-01']]
);
$assert(($resumo['certificados'] ?? 0) === 1 && ($resumo['eventos'] ?? 0) === 1, 'resumo anual');

echo "\nResultado: $ok ok, $fail falhas\n";
exit($fail > 0 ? 1 : 0);
