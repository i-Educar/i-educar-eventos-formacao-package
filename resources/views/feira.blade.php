@extends('eventos::layout')
@section('titulo', 'Feira / banca')
@section('migalha', 'Feira')
@section('icone-tela', 'fa-university')
@section('titulo-tela', 'Feira / banca')
@section('lead')Trabalhos com orientadores, alunos e banca avaliadora (TR 5.12.22 / 5.12.23).@endsection

@section('conteudo')
<section class="bloco">
    <h2><i class="fa fa-plus"></i> Novo trabalho</h2>
    <form method="post" action="{{ url('/eventos-formacao/feira') }}" class="form-grid">
        @csrf
        <label>Evento / feira
            <select name="evento_id" required>
                <option value="">Selecione…</option>
                @foreach($eventos ?? [] as $e)
                    <option value="{{ $e['id'] }}">{{ $e['titulo'] }}</option>
                @endforeach
            </select>
        </label>
        <label class="col-wide">Título do trabalho <input name="titulo" required maxlength="200"></label>
        <label class="col-wide">Orientadores (vírgula ou linha) <textarea name="orientadores" rows="2" required></textarea></label>
        <label class="col-wide">Alunos (vírgula ou linha) <textarea name="alunos" rows="2" required></textarea></label>
        <label class="col-wide">Banca avaliadora (opcional) <textarea name="banca" rows="2"></textarea></label>
        <div class="acoes"><button class="botao" type="submit">Cadastrar</button></div>
    </form>
</section>
<section class="bloco">
    <h2><i class="fa fa-list"></i> Trabalhos</h2>
    @if(($registros ?? []) === [])
        <p style="margin:0;color:var(--suave)">Nenhum trabalho.</p>
    @else
        <div class="lista-obras">
            @foreach($registros as $r)
                @php $p = $r['payload']; @endphp
                <article class="obra">
                    <div>
                        <h3>{{ $r['titulo'] }}</h3>
                        <p class="meta">{{ $r['meta'] ?? '' }}</p>
                        <p class="meta">Alunos: {{ implode(', ', $p['alunos'] ?? []) }}</p>
                        <p class="meta">Orientadores: {{ implode(', ', $p['orientadores'] ?? []) }}</p>
                        @if(!empty($p['banca']))
                            <p class="meta">Banca: {{ implode(', ', $p['banca']) }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</section>
@endsection
