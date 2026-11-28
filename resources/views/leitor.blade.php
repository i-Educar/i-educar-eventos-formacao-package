@extends('eventos::layout')
@section('titulo', 'Leitor de barras')
@section('migalha', 'Leitor')
@section('icone-tela', 'fa-barcode')
@section('titulo-tela', 'Leitor de código de barras')
@section('lead')Entrada e saída por protocolo ou CPF (TR 5.12.17). Use leitor USB no campo Código.@endsection

@section('conteudo')
<section class="bloco">
    <h2><i class="fa fa-barcode"></i> Ler</h2>
    <form method="post" action="{{ url('/eventos-formacao/leitor') }}" class="form-grid" id="form-leitor">
        @csrf
        <label>Evento
            <select name="evento_id" required>
                <option value="">Selecione…</option>
                @foreach($eventos ?? [] as $e)
                    <option value="{{ $e['id'] }}">{{ $e['titulo'] }}</option>
                @endforeach
            </select>
        </label>
        <label>Sentido
            <select name="sentido" required>
                <option value="entrada">Entrada</option>
                <option value="saida">Saída</option>
            </select>
        </label>
        <label class="col-wide">Código (protocolo ou CPF)
            <input name="codigo" required autofocus autocomplete="off" placeholder="Bipe ou digite e Enter">
        </label>
        <div class="acoes"><button class="botao" type="submit">Registrar</button></div>
    </form>
</section>
<section class="bloco">
    <h2><i class="fa fa-list"></i> Presenças recentes</h2>
    @if(($registros ?? []) === [])
        <p style="margin:0;color:var(--suave)">Nenhuma presença.</p>
    @else
        <table>
            <thead><tr><th>Participante</th><th>Evento</th><th>%</th><th>Entrada</th><th>Saída</th><th>Origem</th></tr></thead>
            <tbody>
            @foreach(array_slice($registros, 0, 20) as $r)
                @php $p = $r['payload']; @endphp
                <tr>
                    <td>{{ $r['titulo'] }}</td>
                    <td>{{ $p['evento'] ?? '—' }}</td>
                    <td>{{ $p['percentual'] ?? 0 }}%</td>
                    <td>{{ $p['entrada'] ?? '—' }}</td>
                    <td>{{ $p['saida'] ?? '—' }}</td>
                    <td>{{ $p['origem'] ?? '—' }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</section>
@endsection
