<?php

namespace iEducar\Packages\BuritiEventosFormacao\Services;

/**
 * Resumo anual de certificações (TR 5.12.24).
 */
final class CertificacoesResumo
{
    /**
     * @param  list<array{tipo:string,payload:array<string,mixed>,created_at:?string}>  $eventos
     * @param  list<array{tipo:string,payload:array<string,mixed>,created_at:?string}>  $inscricoes
     * @param  list<array{tipo:string,payload:array<string,mixed>,created_at:?string}>  $certificados
     * @return array<string, scalar>
     */
    public static function porAno(int $ano, array $eventos, array $inscricoes, array $certificados): array
    {
        $noAno = static function (array $rows) use ($ano): array {
            return array_values(array_filter($rows, static function (array $r) use ($ano): bool {
                $em = (string) ($r['payload']['emitido_em'] ?? $r['created_at'] ?? '');
                if ($em === '') {
                    return false;
                }

                return (int) substr($em, 0, 4) === $ano;
            }));
        };

        $evAno = $noAno($eventos);
        $insAno = $noAno($inscricoes);
        $certAno = $noAno($certificados);

        $externos = 0;
        $servidores = 0;
        foreach ($insAno as $i) {
            $tipo = mb_strtolower((string) ($i['payload']['tipo'] ?? ''));
            if ($tipo === 'externo') {
                $externos++;
            } else {
                $servidores++;
            }
        }

        $certExt = 0;
        $certServ = 0;
        foreach ($certAno as $c) {
            $origem = mb_strtolower((string) ($c['payload']['tipo_participante'] ?? $c['payload']['origem'] ?? ''));
            if (str_contains($origem, 'extern')) {
                $certExt++;
            } else {
                $certServ++;
            }
        }

        $carga = 0.0;
        $vagas = 0;
        foreach ($evAno as $e) {
            $carga += (float) ($e['payload']['carga_horaria'] ?? 0);
            $vagas += (int) ($e['payload']['vagas'] ?? 0);
        }

        return [
            'ano' => $ano,
            'inscritos' => count($insAno),
            'participantes' => count($insAno),
            'participantes_externos' => $externos,
            'participantes_prefeitura' => $servidores,
            'inscritos_externos' => $externos,
            'certificados' => count($certAno),
            'certificacao_funcionarios' => $certServ,
            'certificacao_externos' => $certExt,
            'eventos' => count($evAno),
            'carga_horaria_total' => $carga,
            'vagas' => $vagas,
            'desistentes' => 0,
            'envolvidos' => 0,
            'atividades' => 0,
        ];
    }
}
