<?php

namespace iEducar\Packages\BuritiEventosFormacao\Support;

final class Processos
{
    public const int RAIZ = 881900;

    public const int PAINEL = 881901;

    public const int EVENTOS = 881902;

    public const int INSCRICOES = 881903;

    public const int PRESENCA = 881904;

    public const int CERTIFICADOS = 881905;

    public const int MODELOS = 881906;

    public const int AVALIACAO = 881907;

    public const int FEIRA = 881908;

    public const int GRAFICOS = 881909;

    public const int LEITOR = 881910;

    /** Relatórios — frequência por evento */
    public const int REL_FREQUENCIA = 881920;

    /** @return list<int> */
    public static function todos(): array
    {
        return [
            self::RAIZ,
            self::PAINEL,
            self::EVENTOS,
            self::INSCRICOES,
            self::PRESENCA,
            self::CERTIFICADOS,
            self::MODELOS,
            self::AVALIACAO,
            self::FEIRA,
            self::GRAFICOS,
            self::LEITOR,
            self::REL_FREQUENCIA,
        ];
    }

    /** @return array<int, string> */
    public static function titulos(): array
    {
        return [
            self::RAIZ => 'Eventos e formação',
            self::PAINEL => 'Painel',
            self::EVENTOS => 'Eventos',
            self::INSCRICOES => 'Inscrições',
            self::PRESENCA => 'Presença',
            self::CERTIFICADOS => 'Certificados',
            self::MODELOS => 'Modelos de certificado',
            self::AVALIACAO => 'Avaliação',
            self::FEIRA => 'Feira / banca',
            self::GRAFICOS => 'Certificações (ano)',
            self::LEITOR => 'Leitor de barras',
            self::REL_FREQUENCIA => 'Frequência',
        ];
    }
}
