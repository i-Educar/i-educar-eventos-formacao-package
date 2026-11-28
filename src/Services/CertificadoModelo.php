<?php

namespace iEducar\Packages\BuritiEventosFormacao\Services;

/**
 * Modelos de certificado com tags substituíveis (TR 5.12.5 / 5.12.13).
 */
final class CertificadoModelo
{
    /** @return list<string> */
    public static function tagsDisponiveis(): array
    {
        return [
            '{{nome}}',
            '{{documento}}',
            '{{evento}}',
            '{{programa}}',
            '{{ministrantes}}',
            '{{carga_horaria}}',
            '{{local}}',
            '{{periodo}}',
            '{{codigo}}',
            '{{via}}',
            '{{url_validacao}}',
            '{{frequencia}}',
            '{{emitido_em}}',
            '{{municipio}}',
        ];
    }

    public static function padrao(): string
    {
        return implode("\n", [
            'CERTIFICADO',
            '',
            'Certificamos que {{nome}}, documento {{documento}},',
            'participou do evento «{{evento}}»',
            'Programa: {{programa}}',
            'Ministrante(s): {{ministrantes}}',
            'Carga horária: {{carga_horaria}} h · Local: {{local}} · Período: {{periodo}}',
            'Frequência: {{frequencia}}%',
            '',
            'Código {{codigo}} · Via {{via}}',
            'Validação: {{url_validacao}}',
            'Emitido em {{emitido_em}} · {{municipio}}',
        ]);
    }

    /**
     * @param  array<string, scalar|null>  $dados
     */
    public static function renderizar(?string $modelo, array $dados): string
    {
        $tpl = trim((string) $modelo);
        if ($tpl === '') {
            $tpl = self::padrao();
        }
        $map = [];
        foreach (self::tagsDisponiveis() as $tag) {
            $chave = trim($tag, '{}');
            $map[$tag] = (string) ($dados[$chave] ?? '—');
        }

        return strtr($tpl, $map);
    }

    /**
     * @param  array<string, mixed>  $eventoPayload
     * @param  array<string, mixed>  $certPayload
     * @return array<string, scalar|null>
     */
    public static function dadosDoContexto(
        string $nome,
        array $eventoPayload,
        array $certPayload,
        ?string $municipio = null,
    ): array {
        $ministrantes = $eventoPayload['ministrantes'] ?? $eventoPayload['ministrante'] ?? '';
        if (is_array($ministrantes)) {
            $ministrantes = implode(', ', array_map('strval', $ministrantes));
        }

        return [
            'nome' => $nome,
            'documento' => (string) ($certPayload['documento'] ?? $certPayload['cpf'] ?? '—'),
            'evento' => (string) ($certPayload['evento'] ?? $eventoPayload['titulo'] ?? '—'),
            'programa' => (string) ($eventoPayload['programa'] ?? $eventoPayload['programacao'] ?? '—'),
            'ministrantes' => (string) ($ministrantes !== '' ? $ministrantes : '—'),
            'carga_horaria' => (string) ($eventoPayload['carga_horaria'] ?? '—'),
            'local' => (string) ($eventoPayload['local'] ?? '—'),
            'periodo' => trim(($eventoPayload['inicio'] ?? '').' a '.($eventoPayload['fim'] ?? ''), ' a'),
            'codigo' => (string) ($certPayload['codigo'] ?? '—'),
            'via' => (string) ($certPayload['via'] ?? '1'),
            'url_validacao' => (string) ($certPayload['url_validacao'] ?? '—'),
            'frequencia' => (string) ($certPayload['percentual'] ?? '—'),
            'emitido_em' => (string) ($certPayload['emitido_em'] ?? date('d/m/Y H:i')),
            'municipio' => $municipio ?? 'Rede municipal',
        ];
    }
}
