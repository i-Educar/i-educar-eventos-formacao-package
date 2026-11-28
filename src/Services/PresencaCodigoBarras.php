<?php

namespace iEducar\Packages\BuritiEventosFormacao\Services;

/**
 * Check-in/out por código de barras / QR (TR 5.12.17).
 * Código = protocolo da inscrição ou CPF limpo (11 dígitos).
 */
final class PresencaCodigoBarras
{
    public static function normalizarCodigo(string $raw): string
    {
        $c = trim($raw);
        $digitos = preg_replace('/\D+/', '', $c) ?? '';
        if (strlen($digitos) === 11) {
            return $digitos;
        }

        return mb_strtoupper($c);
    }

    /**
     * @param  array<string, mixed>  $inscricaoPayload
     */
    public static function casaComInscricao(string $codigoNormalizado, array $inscricaoPayload, ?string $protocoloMeta = null): bool
    {
        $cpf = preg_replace('/\D+/', '', (string) ($inscricaoPayload['cpf'] ?? '')) ?? '';
        if ($cpf !== '' && $codigoNormalizado === $cpf) {
            return true;
        }
        $prot = mb_strtoupper(trim((string) ($inscricaoPayload['protocolo'] ?? $protocoloMeta ?? '')));

        return $prot !== '' && $codigoNormalizado === $prot;
    }

    /**
     * Atualiza percentual a partir de entrada/saída.
     *
     * @return array{percentual:float,situacao:string,entrada:?string,saida:?string}
     */
    public static function aplicarLeitura(
        string $sentido,
        ?string $entradaAtual,
        ?string $saidaAtual,
        ?string $quando = null,
    ): array {
        $quando ??= date('c');
        $entrada = $entradaAtual;
        $saida = $saidaAtual;
        $sentido = mb_strtolower(trim($sentido));

        if ($sentido === 'entrada') {
            $entrada = $quando;
        } elseif ($sentido === 'saida' || $sentido === 'saída') {
            $saida = $quando;
        }

        if ($entrada && $saida) {
            return ['percentual' => 100.0, 'situacao' => 'presente', 'entrada' => $entrada, 'saida' => $saida];
        }
        if ($entrada) {
            return ['percentual' => 50.0, 'situacao' => 'parcial', 'entrada' => $entrada, 'saida' => $saida];
        }

        return ['percentual' => 0.0, 'situacao' => 'ausente', 'entrada' => $entrada, 'saida' => $saida];
    }
}
