@extends('eventos::layout')
@section('titulo', 'Avaliação do evento')
@section('migalha', 'Avaliação')
@section('icone-tela', 'fa-list-alt')
@section('titulo-tela', 'Avaliação')
@section('lead')Questionário com até 5 opções (TR 5.12.20 / 5.12.21). Obrigatório para liberar certificado.@endsection

@section('conteudo')
<section class="bloco">
    <h2><i class="fa fa-pencil"></i> Registrar respostas</h2>
    <form method="post" action="{{ url('/eventos-formacao/avaliacao') }}" class="form-grid">
        @csrf
        <label>Evento
            <select name="evento_id" required>
                <option value="">Selecione…</option>
                @foreach($eventos ?? [] as $e)
                    <option value="{{ $e['id'] }}">{{ $e['titulo'] }}</option>
                @endforeach
            </select>
        </label>
        <label>Inscrição
            <select name="inscricao_id">
                <option value="">—</option>
                @foreach($inscricoes ?? [] as $i)
                    <option value="{{ $i['id'] }}">{{ $i['titulo'] }} ({{ $i['payload']['evento'] ?? '' }})</option>
                @endforeach
            </select>
        </label>
        <label>Papel
            <select name="papel">
                <option value="participante">Participante</option>
                <option value="palestrante">Palestrante</option>
            </select>
        </label>
        @foreach($perguntas ?? [] as $p)
            <label class="col-wide">{{ $p['texto'] }}
                <select name="respostas[{{ $p['id'] }}]" required>
                    <option value="">Selecione…</option>
                    @foreach($p['opcoes'] as $op)
                        <option value="{{ $op }}">{{ $op }}</option>
                    @endforeach
                </select>
            </label>
        @endforeach
        <div class="acoes"><button class="botao" type="submit">Salvar avaliação</button></div>
    </form>
</section>
<section class="bloco">
    <h2><i class="fa fa-list"></i> Registradas</h2>
    @if(($registros ?? []) === [])
        <p style="margin:0;color:var(--suave)">Nenhuma avaliação.</p>
    @else
        <table>
            <thead><tr><th>Evento</th><th>Papel</th><th>Quando</th></tr></thead>
            <tbody>
            @foreach($registros as $r)
                <tr>
                    <td>{{ $r['titulo'] }}</td>
                    <td>{{ $r['meta'] ?? $r['payload']['papel'] ?? '—' }}</td>
                    <td>{{ $r['payload']['respondido_em'] ?? $r['created_at'] }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</section>
@endsection
