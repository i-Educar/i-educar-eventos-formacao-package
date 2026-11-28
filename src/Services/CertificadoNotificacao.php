<?php

namespace iEducar\Packages\BuritiEventosFormacao\Services;

use iEducar\Packages\BuritiEventosFormacao\Support\PocRegistro;

/** Notificações de emissão / comunidade (TR 5.12.33). */
final class CertificadoNotificacao
{
    public static function emitido(string $nome, string $codigo, int $eventoId, int $inscricaoId, string $cpf = ''): void
    {
        if (! PocRegistro::pronto()) {
            return;
        }
        PocRegistro::salvar('notificacao', 'Certificado emitido: '.$codigo, $nome, [
            'tipo' => 'certificado_emitido',
            'codigo' => $codigo,
            'evento_id' => $eventoId,
            'inscricao_id' => $inscricaoId,
            'cpf' => $cpf !== '' ? preg_replace('/\D+/', '', $cpf) : null,
            'texto' => 'Seu certificado '.$codigo.' está disponível em Meus certificados.',
            'lida' => false,
            'criado_em' => now()->toDateTimeString(),
        ]);
    }

    public static function eventoComunidade(string $tituloEvento, int $eventoId): void
    {
        if (! PocRegistro::pronto()) {
            return;
        }
        PocRegistro::salvar('notificacao', 'Novo evento: '.$tituloEvento, null, [
            'tipo' => 'evento_comunidade',
            'evento_id' => $eventoId,
            'texto' => 'A comunidade escolar foi notificada sobre «'.$tituloEvento.'».',
            'lida' => false,
            'criado_em' => now()->toDateTimeString(),
        ]);
    }

    /**
     * @return list<array{id:int,tipo:string,titulo:string,meta:?string,payload:array,created_at:?string}>
     */
    public static function porCpf(string $cpf): array
    {
        $cpf = preg_replace('/\D+/', '', $cpf) ?? '';
        if ($cpf === '') {
            return [];
        }

        return array_values(array_filter(
            PocRegistro::listar('notificacao'),
            static fn (array $n): bool => ($n['payload']['cpf'] ?? '') === $cpf
        ));
    }
}
