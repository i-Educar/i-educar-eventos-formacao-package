@extends('eventos::portal.layout')
@section('titulo', 'Eventos abertos')

@section('conteudo')
    <h1>Eventos com inscrição aberta</h1>
    <p class="lead">Participe dos eventos liberados para o público externo. Depois use o mesmo portal para marcar presença, avaliar e emitir certificado.</p>
    <p class="meta-linha" style="margin:0 0 14px">
        <a href="{{ url('/eventos-formacao/portal/meus-certificados') }}"><i class="fa fa-id-card-o"></i> Meus certificados</a>
        ·
        <a href="{{ url('/eventos-formacao/portal/validar') }}"><i class="fa fa-qrcode"></i> Validar certificado</a>
    </p>

    <section class="cartao">
        <h2><i class="fa fa-calendar"></i> Disponíveis agora</h2>
        @if(($eventos ?? []) === [])
            <p class="meta-linha" style="margin:0">Nenhum evento com inscrição externa aberta no momento.</p>
        @else
            <div class="lista-eventos">
                @foreach($eventos as $e)
                    @php
                        $p = $e['payload'];
                        $token = $p['publico_token'] ?? null;
                        $restantes = \iEducar\Packages\BuritiEventosFormacao\Support\EventoPublico::vagasRestantes($e);
                    @endphp
                    <article class="item-evento">
                        <div>
                            <h3>{{ $e['titulo'] }}</h3>
                            <p class="meta-linha">
                                {{ $p['local'] ?? 'Local a definir' }}
                                · {{ $p['inicio'] ?? '—' }} → {{ $p['fim'] ?? '—' }}
                                @if($restantes !== null)
                                    · {{ $restantes }} vaga(s)
                                @endif
                            </p>
                        </div>
                        @if($token)
                            <a class="botao" href="{{ url('/eventos-formacao/portal/evento/'.$token) }}">
                                <i class="fa fa-ticket"></i> Inscrever-se
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
