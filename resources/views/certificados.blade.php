@extends('eventos::layout')
@section('titulo', 'Certificados')
@section('migalha', 'Certificados')
@section('icone-tela', 'fa-certificate')
@section('titulo-tela', 'Certificados')
@section('lead')Emissão com frequência ≥ {{ $minimo ?? 75 }}%, evento encerrado e avaliação. PDF via exportação · LibreSign unitário/lote.@endsection

@section('conteudo')
<section class="bloco">
    <h2><i class="fa fa-certificate"></i> Emitir (unitário)</h2>
    <form method="post" action="{{ url('/eventos-formacao/certificados') }}" class="form-grid">
        @csrf
        <label class="col-wide">Presença elegível
            <select name="presenca_id" required>
                <option value="">Selecione…</option>
                @foreach($presencas ?? [] as $p)
                    @php $pct = (float) ($p['payload']['percentual'] ?? 0); @endphp
                    <option value="{{ $p['id'] }}" @if($pct < ($minimo ?? 75)) disabled @endif>
                        {{ $p['titulo'] }} — {{ $p['payload']['evento'] ?? '' }} ({{ $pct }}%)
                    </option>
                @endforeach
            </select>
        </label>
        <label>E-mail signatário (LibreSign) <input type="email" name="signer_email" placeholder="opcional"></label>
        <label>Nome autoridade <input name="signer_nome" placeholder="Secretário(a)"></label>
        <label>Cargo <input name="signer_cargo" value="Secretaria de Educação"></label>
        <label style="display:flex;align-items:center;gap:8px;font-weight:700;color:var(--tinta)">
            <input type="checkbox" name="enviar_libresign" value="1" @if($libresign ?? false) checked @endif>
            Enviar ao LibreSign
        </label>
        <div class="acoes"><button class="botao" type="submit">Emitir certificado</button></div>
    </form>
</section>

<section class="bloco">
    <h2><i class="fa fa-files-o"></i> Emitir em lote</h2>
    <form method="post" action="{{ url('/eventos-formacao/certificados/lote') }}" class="form-grid">
        @csrf
        <label class="col-wide">Presenças (Ctrl+clique)
            <select name="presenca_ids[]" multiple size="6" required style="min-height:120px">
                @foreach($presencas ?? [] as $p)
                    @php $pct = (float) ($p['payload']['percentual'] ?? 0); @endphp
                    @if($pct >= ($minimo ?? 75))
                        <option value="{{ $p['id'] }}">{{ $p['titulo'] }} — {{ $p['payload']['evento'] ?? '' }} ({{ $pct }}%)</option>
                    @endif
                @endforeach
            </select>
        </label>
        <label>E-mail signatário <input type="email" name="signer_email"></label>
        <label>Nome <input name="signer_nome"></label>
        <label>Cargo <input name="signer_cargo" value="Secretaria de Educação"></label>
        <div class="acoes"><button class="botao" type="submit">Assinar lote</button></div>
    </form>
</section>

<section class="bloco">
    <h2><i class="fa fa-list"></i> Emitidos</h2>
    @if(($registros ?? []) === [])
        <p style="margin:0;color:var(--suave)">Nenhum certificado emitido.</p>
    @else
        <table>
            <thead><tr><th>Participante</th><th>Evento</th><th>Código</th><th>Via</th><th>Freq.</th><th>LS</th><th></th></tr></thead>
            <tbody>
            @foreach($registros as $r)
                @php $p = $r['payload']; @endphp
                <tr>
                    <td>{{ $r['titulo'] }}</td>
                    <td>{{ $p['evento'] ?? '—' }}</td>
                    <td><code>{{ $p['codigo'] ?? $r['meta'] }}</code></td>
                    <td>{{ $p['via'] ?? 1 }}</td>
                    <td>{{ $p['percentual'] ?? 0 }}%</td>
                    <td>{{ $p['status_libresign'] ?? '—' }}</td>
                    <td style="white-space:nowrap">
                        <form method="post" action="{{ url('/eventos-formacao/certificados/pdf') }}" style="display:inline">@csrf
                            <input type="hidden" name="certificado_id" value="{{ $r['id'] }}">
                            <button class="botao claro" type="submit" style="padding:4px 8px;font-size:.75rem">PDF</button>
                        </form>
                        <a class="botao claro" style="padding:4px 8px;font-size:.75rem" href="{{ $p['url_validacao'] ?? url('/eventos-formacao/portal/validar/'.($p['codigo'] ?? '')) }}" target="_blank">Validar</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</section>

<section class="bloco">
    <h2><i class="fa fa-file-text-o"></i> Declaração de presença</h2>
    <form method="post" action="{{ url('/eventos-formacao/certificados/declaracao') }}" class="form-grid">
        @csrf
        <label class="col-wide">Presença
            <select name="presenca_id" required>
                <option value="">Selecione…</option>
                @foreach($presencas ?? [] as $p)
                    <option value="{{ $p['id'] }}">{{ $p['titulo'] }} — {{ $p['payload']['evento'] ?? '' }}</option>
                @endforeach
            </select>
        </label>
        <div class="acoes"><button class="botao claro" type="submit">Gerar PDF</button></div>
    </form>
</section>
@endsection
