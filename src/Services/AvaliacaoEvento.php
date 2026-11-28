<?php

namespace iEducar\Packages\BuritiEventosFormacao\Services;

/**
 * Questionário de avaliação do evento (TR 5.12.20 / 5.12.21).
 */
final class AvaliacaoEvento
{
    /** @return list<array{id:string,texto:string,opcoes:list<string>}> */
    public static function perguntasPadrao(): array
    {
        return [
            [
                'id' => 'conteudo',
                'texto' => 'Como avalia o conteúdo do evento?',
                'opcoes' => ['Excelente', 'Bom', 'Regular', 'Ruim', 'Péssimo'],
            ],
            [
                'id' => 'organizacao',
                'texto' => 'Como avalia a organização?',
                'opcoes' => ['Excelente', 'Bom', 'Regular', 'Ruim', 'Péssimo'],
            ],
            [
                'id' => 'recomendaria',
                'texto' => 'Recomendaria este evento?',
                'opcoes' => ['Sim', 'Talvez', 'Não', 'Não sei', 'Prefiro não responder'],
            ],
        ];
    }

    /**
     * @param  list<array{id:string,texto:string,opcoes:list<string>}>  $perguntas
     * @param  array<string, string>  $respostas id => opção
     * @return array{ok:bool, motivo:?string}
     */
    public static function validarRespostas(array $perguntas, array $respostas): array
    {
        foreach ($perguntas as $p) {
            $id = (string) ($p['id'] ?? '');
            if ($id === '') {
                continue;
            }
            $resp = trim((string) ($respostas[$id] ?? ''));
            if ($resp === '') {
                return ['ok' => false, 'motivo' => 'Responda todas as perguntas (faltou: '.$id.').'];
            }
            $opcoes = array_map('strval', $p['opcoes'] ?? []);
            if ($opcoes !== [] && ! in_array($resp, $opcoes, true)) {
                return ['ok' => false, 'motivo' => 'Opção inválida em '.$id.'.'];
            }
            if (count($opcoes) > 5) {
                return ['ok' => false, 'motivo' => 'Pergunta '.$id.' excede 5 opções (TR 5.12.21).'];
            }
        }

        return ['ok' => true, 'motivo' => null];
    }
}
