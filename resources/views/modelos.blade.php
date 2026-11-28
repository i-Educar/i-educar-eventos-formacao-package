@extends('eventos::layout')
@section('titulo', 'Modelos de certificado')
@section('migalha', 'Modelos')
@section('icone-tela', 'fa-file-text-o')
@section('titulo-tela', 'Modelos de certificado')
@section('lead')Tags substituídas na emissão (TR 5.12.5 / 5.12.13).@endsection

@section('conteudo')
<section class="bloco">
    <h2><i class="fa fa-tags"></i> Tags</h2>
    <p style="margin:0 0 8px;color:var(--suave)">{{ implode(' · ', $tags ?? []) }}</p>
</section>
<section class="bloco">
    <h2><i class="fa fa-edit"></i> Modelo</h2>
    <form method="post" action="{{ url('/eventos-formacao/modelos') }}" class="form-grid">
        @csrf
        <label class="col-wide">Texto
            <textarea name="texto" rows="14" required>{{ old('texto', $modelo['payload']['texto'] ?? $padrao) }}</textarea>
        </label>
        <div class="acoes"><button class="botao" type="submit">Salvar modelo</button></div>
    </form>
</section>
<section class="bloco">
    <h2><i class="fa fa-eye"></i> Pré-visualização</h2>
    <pre style="white-space:pre-wrap;margin:0;font-family:inherit;background:var(--clara);padding:12px;border-radius:10px">{{ $preview }}</pre>
</section>
@endsection
