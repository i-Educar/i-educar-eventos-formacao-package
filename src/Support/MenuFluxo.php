<?php

namespace iEducar\Packages\BuritiEventosFormacao\Support;

final class MenuFluxo
{
    /**
     * @param  array<string, bool>  $permite
     * @return list<array{nome:string,itens:list<array{rotulo:string,url:string,icone:string,chave:string}>}>
     */
    public static function grupos(array $permite): array
    {
        $item = static function (string $chave, string $rotulo, string $url, string $icone) use ($permite): ?array {
            if (! ($permite[$chave] ?? true)) {
                return null;
            }

            return compact('chave', 'rotulo', 'url', 'icone');
        };
        $filtrar = static fn (array $itens): array => array_values(array_filter($itens));

        return array_values(array_filter([
            [
                'nome' => 'Gestão',
                'itens' => $filtrar([
                    $item('painel', 'Painel', '/eventos-formacao', 'fa-th-large'),
                    $item('eventos', 'Eventos', '/eventos-formacao/eventos', 'fa-calendar'),
                    $item('inscricoes', 'Inscrições', '/eventos-formacao/inscricoes', 'fa-ticket'),
                    $item('feira', 'Feira / banca', '/eventos-formacao/feira', 'fa-university'),
                ]),
            ],
            [
                'nome' => 'No dia',
                'itens' => $filtrar([
                    $item('presenca', 'Presença', '/eventos-formacao/presenca', 'fa-check-square-o'),
                    $item('leitor', 'Leitor de barras', '/eventos-formacao/leitor', 'fa-barcode'),
                    $item('avaliacao', 'Avaliação', '/eventos-formacao/avaliacao', 'fa-list-alt'),
                    $item('certificados', 'Certificados', '/eventos-formacao/certificados', 'fa-certificate'),
                    $item('modelos', 'Modelos', '/eventos-formacao/modelos', 'fa-file-text-o'),
                ]),
            ],
            [
                'nome' => 'Público',
                'itens' => $filtrar([
                    $item('portal', 'Portal externo', '/eventos-formacao/portal', 'fa-external-link'),
                    $item('validar', 'Validar certificado', '/eventos-formacao/portal/validar', 'fa-qrcode'),
                    $item('meus', 'Meus certificados', '/eventos-formacao/portal/meus-certificados', 'fa-id-card-o'),
                    $item('graficos', 'Certificações (ano)', '/eventos-formacao/graficos', 'fa-bar-chart'),
                ]),
            ],
        ], static fn (array $g): bool => $g['itens'] !== []));
    }
}
