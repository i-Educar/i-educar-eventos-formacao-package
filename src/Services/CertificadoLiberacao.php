<?php

namespace iEducar\Packages\BuritiEventosFormacao\Services;

/**
 * Regras de liberação do certificado (TR 5.12.7 / 5.12.34 / 5.12.35).
 */
final class CertificadoLiberacao
{
    /**
     * @param  array<string, mixed>  $eventoPayload
     * @return array{ok:bool, motivo:?string}
     */
    public static function avaliar(
        array $eventoPayload,
        float $frequenciaPercentual,
        bool $questionarioRespondido,
        float $minimoFrequencia = 75.0,
        string $papel = 'participante',
    ): array {
        $status = mb_strtolower(trim((string) ($eventoPayload['status'] ?? '')));
        $exigeConclusao = (bool) ($eventoPayload['certificado_exige_conclusao'] ?? true);
        if ($exigeConclusao && ! in_array($status, ['encerrado', 'concluido', 'concluído'], true)) {
            return ['ok' => false, 'motivo' => 'Evento ainda não concluído/encerrado.'];
        }

        if (! CertificadoPresenca::elegivel($frequenciaPercentual, $minimoFrequencia)) {
            return [
                'ok' => false,
                'motivo' => sprintf('Frequência %.1f%% abaixo do mínimo %.1f%%.', $frequenciaPercentual, $minimoFrequencia),
            ];
        }

        $exigeAvaliacao = (bool) ($eventoPayload['certificado_exige_avaliacao'] ?? true);
        if ($papel === 'palestrante') {
            $exigeAvaliacao = (bool) ($eventoPayload['certificado_palestrante_exige_avaliacao'] ?? true);
        }
        if ($exigeAvaliacao && ! $questionarioRespondido) {
            return ['ok' => false, 'motivo' => 'Questionário de avaliação pendente.'];
        }

        return ['ok' => true, 'motivo' => null];
    }
}
