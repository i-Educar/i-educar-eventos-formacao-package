@extends('eventos::portal.layout')
@section('titulo', 'Avaliação')
@section('conteudo')
<section class="bloco">
    <h1 style="margin:0 0 8px;font-size:1.2rem">Avaliação — {{ $evento['titulo'] ?? '' }}</h1>
    <p style="margin:0 0 12px;color:var(--suave)">Obrigatória para liberar o certificado.</p>
    <form method="post" action="{{ url('/eventos-formacao/portal/avaliacao/'.$token) }}" class="form-grid">
        @csrf
        <label class="col-wide">CPF da inscrição <input name="cpf" required maxlength="14"></label>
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
        <div class="acoes"><button class="botao" type="submit">Enviar avaliação</button></div>
    </form>
</section>
@endsection
