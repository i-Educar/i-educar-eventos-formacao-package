<?php

namespace iEducar\Packages\BuritiEventosFormacao\Services;

/**
 * Trabalhos de feira + banca (TR 5.12.22 / 5.12.23).
 */
final class FeiraTrabalho
{
    /**
     * @param  list<string>  $orientadores
     * @param  list<string>  $alunos
     * @param  list<string>  $banca
     * @return array{ok:bool,motivo:?string,payload?:array<string,mixed>}
     */
    public static function montar(
        string $titulo,
        int $eventoId,
        array $orientadores,
        array $alunos,
        array $banca = [],
    ): array {
        $titulo = trim($titulo);
        if ($titulo === '') {
            return ['ok' => false, 'motivo' => 'Informe o título do trabalho.'];
        }
        if ($eventoId <= 0) {
            return ['ok' => false, 'motivo' => 'Evento inválido.'];
        }
        $orientadores = array_values(array_filter(array_map('trim', $orientadores)));
        $alunos = array_values(array_filter(array_map('trim', $alunos)));
        $banca = array_values(array_filter(array_map('trim', $banca)));
        if ($alunos === []) {
            return ['ok' => false, 'motivo' => 'Informe ao menos um aluno.'];
        }
        if ($orientadores === []) {
            return ['ok' => false, 'motivo' => 'Informe ao menos um orientador.'];
        }

        return [
            'ok' => true,
            'motivo' => null,
            'payload' => [
                'evento_id' => $eventoId,
                'titulo' => $titulo,
                'orientadores' => $orientadores,
                'alunos' => $alunos,
                'banca' => $banca,
            ],
        ];
    }
}
