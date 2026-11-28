@extends('eventos::portal.layout')
@section('titulo', 'Validar certificado')
@section('conteudo')
<section class="bloco">
    <h1 style="margin:0 0 8px;font-size:1.2rem"><i class="fa fa-qrcode"></i> Validação pública</h1>
    <p style="margin:0 0 12px;color:var(--suave)">Informe o código CERT-… ou UUID LibreSign.</p>
    <form method="get" action="{{ url('/eventos-formacao/portal/validar') }}" class="form-grid">
        <label class="col-wide">Código
            <input name="codigo" value="{{ $codigo }}" required placeholder="CERT-1-2-abcd1234">
        </label>
        <div class="acoes"><button class="botao" type="submit">Validar</button></div>
    </form>
</section>
@if($codigo !== '')
<section class="bloco">
    @if($valido && $certificado)
        @php $p = $certificado['payload']; @endphp
        <p class="flash ok" style="margin:0 0 10px">Certificado <strong>válido</strong>.</p>
        <table>
            <tr><th>Participante</th><td>{{ $certificado['titulo'] }}</td></tr>
            <tr><th>Evento</th><td>{{ $p['evento'] ?? '—' }}</td></tr>
            <tr><th>Código</th><td><code>{{ $p['codigo'] ?? '' }}</code></td></tr>
            <tr><th>Via</th><td>{{ $p['via'] ?? 1 }}</td></tr>
            <tr><th>Frequência</th><td>{{ $p['percentual'] ?? '—' }}%</td></tr>
            <tr><th>Emitido em</th><td>{{ $p['emitido_em'] ?? '—' }}</td></tr>
            @if(!empty($p['libresign_uuid']))
                <tr><th>LibreSign UUID</th><td><code>{{ $p['libresign_uuid'] }}</code></td></tr>
            @endif
        </table>
    @else
        <p class="flash erro" style="margin:0">Código não encontrado.</p>
    @endif
</section>
@endif
@endsection
