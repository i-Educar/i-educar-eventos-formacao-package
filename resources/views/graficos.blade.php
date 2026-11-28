@extends('eventos::layout')
@section('titulo', 'Certificações por ano')
@section('migalha', 'Gráficos')
@section('icone-tela', 'fa-bar-chart')
@section('titulo-tela', 'Resumo de certificações')
@section('lead')Indicadores anuais (TR 5.12.24).@endsection

@section('conteudo')
<section class="bloco">
    <form method="get" class="form-grid" style="margin:0 0 12px">
        <label>Ano <input type="number" name="ano" value="{{ $ano }}" min="2020" max="2100"></label>
        <div class="acoes"><button class="botao" type="submit">Atualizar</button></div>
    </form>
    <div class="numeros">
        @foreach([
            ['Inscritos', $resumo['inscritos'] ?? 0, 'fa-ticket'],
            ['Externos', $resumo['participantes_externos'] ?? 0, 'fa-users'],
            ['Prefeitura', $resumo['participantes_prefeitura'] ?? 0, 'fa-building'],
            ['Certificados', $resumo['certificados'] ?? 0, 'fa-certificate'],
            ['Cert. funcionários', $resumo['certificacao_funcionarios'] ?? 0, 'fa-id-badge'],
            ['Cert. externos', $resumo['certificacao_externos'] ?? 0, 'fa-globe'],
            ['Eventos', $resumo['eventos'] ?? 0, 'fa-calendar'],
            ['CH total', $resumo['carga_horaria_total'] ?? 0, 'fa-clock-o'],
            ['Vagas', $resumo['vagas'] ?? 0, 'fa-th'],
        ] as $kpi)
            <article>
                <div class="kpi-ico"><i class="fa {{ $kpi[2] }}"></i></div>
                <span>{{ $kpi[0] }}</span>
                <strong>{{ $kpi[1] }}</strong>
            </article>
        @endforeach
    </div>
    @php
        $max = max(1, (int) ($resumo['inscritos'] ?? 0), (int) ($resumo['certificados'] ?? 0));
        $bar = static fn ($v) => max(4, (int) round(((float) $v / $max) * 100));
    @endphp
    <div style="display:grid;gap:8px;margin-top:8px">
        <div>
            <span style="font-size:.8rem;color:var(--suave)">Inscritos</span>
            <div style="height:14px;background:var(--clara);border-radius:8px;overflow:hidden">
                <div style="height:100%;width:{{ $bar($resumo['inscritos'] ?? 0) }}%;background:var(--cor)"></div>
            </div>
        </div>
        <div>
            <span style="font-size:.8rem;color:var(--suave)">Certificados</span>
            <div style="height:14px;background:var(--clara);border-radius:8px;overflow:hidden">
                <div style="height:100%;width:{{ $bar($resumo['certificados'] ?? 0) }}%;background:var(--ambar)"></div>
            </div>
        </div>
    </div>
</section>
@endsection
