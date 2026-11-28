@extends('eventos::portal.layout')
@section('titulo', 'Meus certificados')
@section('conteudo')
<section class="bloco">
    <h1 style="margin:0 0 8px;font-size:1.2rem"><i class="fa fa-id-card-o"></i> Meus certificados</h1>
    <p style="margin:0 0 12px;color:var(--suave)">Consulte pelo CPF da inscrição.</p>
    <form method="post" action="{{ url('/eventos-formacao/portal/meus-certificados') }}" class="form-grid">
        @csrf
        <label class="col-wide">CPF <input name="cpf" value="{{ $cpf }}" required maxlength="14"></label>
        <div class="acoes"><button class="botao" type="submit">Buscar</button></div>
    </form>
</section>
@if($cpf !== '')
<section class="bloco">
    <h2 style="margin:0 0 10px;font-size:1rem">Certificados</h2>
    @if(($certificados ?? []) === [])
        <p style="margin:0;color:var(--suave)">Nenhum certificado para este CPF.</p>
    @else
        <table>
            <thead><tr><th>Evento</th><th>Código</th><th>Via</th><th></th></tr></thead>
            <tbody>
            @foreach($certificados as $c)
                @php $p = $c['payload']; @endphp
                <tr>
                    <td>{{ $p['evento'] ?? $c['titulo'] }}</td>
                    <td><code>{{ $p['codigo'] ?? '' }}</code></td>
                    <td>{{ $p['via'] ?? 1 }}</td>
                    <td><a href="{{ $p['url_validacao'] ?? url('/eventos-formacao/portal/validar/'.($p['codigo'] ?? '')) }}">Validar</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</section>
@if(($notificacoes ?? []) !== [])
<section class="bloco">
    <h2 style="margin:0 0 10px;font-size:1rem">Notificações</h2>
    <ul style="margin:0;padding-left:18px">
        @foreach($notificacoes as $n)
            <li>{{ $n['payload']['texto'] ?? $n['titulo'] }} <small style="color:var(--suave)">({{ $n['payload']['criado_em'] ?? $n['created_at'] }})</small></li>
        @endforeach
    </ul>
</section>
@endif
@endif
<p style="margin:12px 0 0"><a href="{{ url('/eventos-formacao/portal') }}">← Portal</a></p>
@endsection
