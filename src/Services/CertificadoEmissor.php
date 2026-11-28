<?php

namespace iEducar\Packages\BuritiEventosFormacao\Services;

use iEducar\Packages\BuritiEventosFormacao\Support\PocRegistro;
use Throwable;

/**
 * Emite certificado: modelo → PDF (exportação) → LibreSign opcional → registro.
 */
final class CertificadoEmissor
{
    /**
     * @param  array<string, mixed>  $evento
     * @param  array<string, mixed>  $presenca
     * @param  array<string, mixed>|null  $inscricao
     * @param  list<array{account?:string,email?:string,displayName?:string,nome?:string,cargo?:string}>  $signers
     * @return array{ok:bool,motivo:?string,certificado_id?:int,codigo?:string,url_validacao?:?string}
     */
    public static function emitir(
        array $evento,
        array $presenca,
        ?array $inscricao,
        array $signers = [],
        bool $enviarLibreSign = true,
        string $papel = 'participante',
        ?string $modeloTexto = null,
    ): array {
        $eventoPayload = $evento['payload'] ?? [];
        $pct = (float) ($presenca['payload']['percentual'] ?? 0);
        $min = (float) config('eventos.frequencia_minima_certificado', 75);
        $inscId = (int) ($presenca['payload']['inscricao_id'] ?? ($inscricao['id'] ?? 0));

        $questionarioOk = self::avaliacaoRespondida((int) ($evento['id'] ?? 0), $inscId, $papel);
        $lib = CertificadoLiberacao::avaliar($eventoPayload, $pct, $questionarioOk, $min, $papel);
        if (! $lib['ok']) {
            return ['ok' => false, 'motivo' => $lib['motivo']];
        }

        $eventoId = (int) ($evento['id'] ?? 0);
        $codigo = CertificadoPresenca::codigo($eventoId, $inscId > 0 ? $inscId : (int) ($presenca['id'] ?? 0));
        foreach (PocRegistro::listar('certificado') as $c) {
            if (($c['payload']['codigo'] ?? '') === $codigo) {
                return [
                    'ok' => true,
                    'motivo' => null,
                    'certificado_id' => (int) $c['id'],
                    'codigo' => $codigo,
                    'url_validacao' => $c['payload']['url_validacao'] ?? self::urlValidador($codigo),
                ];
            }
        }

        $via = 1 + count(array_filter(
            PocRegistro::listar('certificado'),
            static fn (array $c): bool => (int) ($c['payload']['evento_id'] ?? 0) === $eventoId
                && (int) ($c['payload']['inscricao_id'] ?? 0) === $inscId
        ));

        $urlValidacao = self::urlValidador($codigo);
        $nome = (string) ($inscricao['titulo'] ?? $presenca['titulo'] ?? 'Participante');
        $cpf = (string) ($inscricao['payload']['cpf'] ?? '');
        $municipio = (string) (config('legacy.app.entity.name') ?: 'Rede municipal');
        $modelo = $modeloTexto
            ?? (string) ($eventoPayload['certificado_modelo'] ?? '')
            ?: CertificadoModelo::padrao();

        $certPayloadBase = [
            'presenca_id' => (int) ($presenca['id'] ?? 0),
            'inscricao_id' => $inscId,
            'evento_id' => $eventoId,
            'evento' => $evento['titulo'] ?? ($eventoPayload['titulo'] ?? null),
            'percentual' => $pct,
            'codigo' => $codigo,
            'via' => $via,
            'cpf' => $cpf !== '' ? $cpf : null,
            'documento' => $cpf !== '' ? $cpf : null,
            'url_validacao' => $urlValidacao,
            'papel' => $papel,
            'tipo_participante' => $inscricao['payload']['tipo'] ?? 'servidor',
            'emitido_em' => now()->toDateTimeString(),
            'status_libresign' => 'pendente',
        ];

        $texto = CertificadoModelo::renderizar(
            $modelo,
            CertificadoModelo::dadosDoContexto($nome, array_merge($eventoPayload, ['titulo' => $evento['titulo'] ?? '']), $certPayloadBase, $municipio)
        );
        $certPayloadBase['texto'] = $texto;

        $pdfBin = self::gerarPdf($texto, $codigo);
        $certPayloadBase['pdf_bytes'] = $pdfBin !== null ? strlen($pdfBin) : 0;

        if ($enviarLibreSign && $pdfBin !== null && $signers !== []) {
            $ls = self::enviarLibreSign('Certificado '.$codigo, $pdfBin, $signers, [
                'modulo' => 'eventos-formacao',
                'codigo_certificado' => $codigo,
                'evento_id' => $eventoId,
            ]);
            if ($ls !== null) {
                $certPayloadBase['libresign_uuid'] = $ls['uuid'] ?? null;
                $certPayloadBase['pedido_assinatura_id'] = $ls['pedido_id'] ?? null;
                $certPayloadBase['status_libresign'] = $ls['status'] ?? 'aguardando';
                if (! empty($ls['url_validacao'])) {
                    $certPayloadBase['url_validacao_libresign'] = $ls['url_validacao'];
                }
            }
        }

        $id = PocRegistro::salvar('certificado', $nome, $codigo, $certPayloadBase);
        CertificadoNotificacao::emitido($nome, $codigo, $eventoId, $inscId, $cpf);

        return [
            'ok' => true,
            'motivo' => null,
            'certificado_id' => $id,
            'codigo' => $codigo,
            'url_validacao' => $urlValidacao,
        ];
    }

    /**
     * @param  list<int>  $presencaIds
     * @param  list<array{account?:string,email?:string,displayName?:string,nome?:string,cargo?:string}>  $signers
     * @return array{ok:int,falhas:list<string>}
     */
    public static function emitirLote(array $presencaIds, array $signers = [], bool $enviarLibreSign = true): array
    {
        $ok = 0;
        $falhas = [];
        foreach ($presencaIds as $pid) {
            $pres = PocRegistro::buscar((int) $pid);
            if ($pres === null || $pres['tipo'] !== 'presenca') {
                $falhas[] = 'Presença #'.$pid.' inválida';
                continue;
            }
            $evento = PocRegistro::buscar((int) ($pres['payload']['evento_id'] ?? 0));
            if ($evento === null || $evento['tipo'] !== 'evento') {
                $falhas[] = 'Evento da presença #'.$pid.' não encontrado';
                continue;
            }
            $insc = null;
            $inscId = (int) ($pres['payload']['inscricao_id'] ?? 0);
            if ($inscId > 0) {
                $insc = PocRegistro::buscar($inscId);
            }
            $r = self::emitir($evento, $pres, $insc, $signers, $enviarLibreSign);
            if ($r['ok']) {
                $ok++;
            } else {
                $falhas[] = ($pres['titulo'] ?? '#'.$pid).': '.($r['motivo'] ?? 'falha');
            }
        }

        return ['ok' => $ok, 'falhas' => $falhas];
    }

    public static function urlValidador(string $codigo): string
    {
        return url('/eventos-formacao/portal/validar/'.$codigo);
    }

    public static function buscarPorCodigo(string $codigo): ?array
    {
        $codigo = trim($codigo);
        if ($codigo === '') {
            return null;
        }
        foreach (PocRegistro::listar('certificado') as $c) {
            if (($c['payload']['codigo'] ?? '') === $codigo) {
                return $c;
            }
            if (($c['payload']['libresign_uuid'] ?? '') === $codigo) {
                return $c;
            }
        }

        return null;
    }

    private static function avaliacaoRespondida(int $eventoId, int $inscricaoId, string $papel): bool
    {
        if ($eventoId <= 0) {
            return false;
        }
        foreach (PocRegistro::listar('avaliacao') as $a) {
            if ((int) ($a['payload']['evento_id'] ?? 0) !== $eventoId) {
                continue;
            }
            if ($inscricaoId > 0 && (int) ($a['payload']['inscricao_id'] ?? 0) !== $inscricaoId) {
                continue;
            }
            if (($a['payload']['papel'] ?? 'participante') !== $papel) {
                continue;
            }

            return true;
        }

        return false;
    }

    private static function gerarPdf(string $texto, string $codigo): ?string
    {
        try {
            if (class_exists(\iEducar\Packages\BuritiExportacaoUnificada\Drivers\PdfDriver::class)
                && class_exists(\iEducar\Packages\BuritiExportacaoUnificada\Support\TabelaExportacao::class)) {
                $linhas = array_map(
                    static fn (string $l): array => [$l],
                    preg_split("/\r\n|\n|\r/", $texto) ?: [$texto]
                );
                $tabela = new \iEducar\Packages\BuritiExportacaoUnificada\Support\TabelaExportacao(
                    'Certificado '.$codigo,
                    ['Conteúdo'],
                    $linhas,
                    'Eventos e formação',
                );

                return (new \iEducar\Packages\BuritiExportacaoUnificada\Drivers\PdfDriver())->gerar($tabela);
            }
        } catch (Throwable) {
            // fallback abaixo
        }

        // PDF mínimo embutido (sem dependência) — texto em Helvetica.
        $safe = preg_replace('/[^\x20-\x7E]/', '?', $texto) ?? $codigo;
        $lines = explode("\n", wordwrap($safe, 90, "\n", true));
        $y = 800;
        $ops = ["BT /F1 11 Tf 40 {$y} Td"];
        foreach ($lines as $i => $linha) {
            $esc = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $linha);
            $ops[] = $i === 0 ? "({$esc}) Tj" : "0 -14 Td ({$esc}) Tj";
        }
        $ops[] = 'ET';
        $stream = implode("\n", $ops);
        $objs = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            3 => '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            4 => '<< /Length '.strlen($stream)." >>\nstream\n{$stream}\nendstream",
            5 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];
        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objs as $i => $body) {
            $offsets[$i] = strlen($pdf);
            $pdf .= $i." 0 obj\n{$body}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= 'xref\n0 '.(count($objs) + 1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for ($i = 1; $i <= count($objs); $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }
        $pdf .= 'trailer<< /Size '.(count($objs) + 1).' /Root 1 0 R >>\nstartxref\n'.$xref."\n%%EOF";

        return $pdf;
    }

    /**
     * @param  list<array{account?:string,email?:string,displayName?:string,nome?:string,cargo?:string}>  $signers
     * @param  array<string,mixed>  $meta
     * @return array{uuid:?string,pedido_id:?int,status:?string,url_validacao:?string}|null
     */
    private static function enviarLibreSign(string $titulo, string $pdfBinary, array $signers, array $meta): ?array
    {
        try {
            if (! class_exists(\iEducar\Packages\BuritiAssinaturaDigital\Services\AssinaturaOrquestrador::class)) {
                return null;
            }
            $orch = app(\iEducar\Packages\BuritiAssinaturaDigital\Services\AssinaturaOrquestrador::class);
            if (! $orch->disponivel()) {
                return null;
            }
            $r = $orch->solicitar($titulo, $pdfBinary, $signers, $meta, 'certificado-eventos.pdf');
            $pedido = $r['pedido'] ?? [];

            return [
                'uuid' => $pedido['libresign_uuid'] ?? null,
                'pedido_id' => isset($pedido['id']) ? (int) $pedido['id'] : null,
                'status' => $pedido['status'] ?? ($pedido['status_libresign'] ?? null),
                'url_validacao' => $r['url_validacao'] ?? ($pedido['url_validacao'] ?? null),
            ];
        } catch (Throwable) {
            return null;
        }
    }
}
