@extends('layout.sistema')

@section('conteudo')
<div class="d-flex justify-content-between">
    <h3 class="card-title">Pesquisar</h3>

</div>
<hr>
@if($mensagem = Session::get('mensagem'))
    <div class="alert alert-success alert-dismissible mt-3" role="alert">
        {{ $mensagem }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
@if($mensagem = Session::get('mensagem_erro'))
    <div class="alert alert-danger alert-dismissible mt-3" role="alert">
        {{ $mensagem }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif
<div class="row">
    @foreach($publicacaos as $publicacao)
    <div class="col-md-6 mb-3">
        <div class="card" style="height: 100%">
            <div class="card-body">
                <h5 class="card-title">{{ $publicacao->titulo }}</h5>
                <div class="card-subtitle mb-3">
                    @foreach($publicacao->assuntos as $assunto)
                        <a href="{{ route('pesquisar.assuntos', $assunto->id) }}">
                            <span class="badge rounded-pill bg-label-primary">{{$assunto->nome}}</span>
                        </a>
                    @endforeach
                </div>
                <span title='{{ $publicacao->ementa }}'>
                    <p class="card-text">
                        {!! substr($publicacao->ementa,0,500) !!} ...
                    </p>
                </span>
                <div class="card-subtitle mb-3">
                    Emissor:<br>
                    <b>{{ $publicacao->emissor->nome }}</b>
                </div>
                <div class="d-flex justify-content-between mt-3">
                    <div class="card-subtitle mb-3">
                        Data Emissão: <br>
                        <b>{{ dataDbForm($publicacao->dt_emissao) }}</b>
                    </div>
                    <div class="card-subtitle mb-3">
                        Data Publicacao: <br>
                        <b>{{ dataDbForm($publicacao->dt_publicacao) }}</b>
                    </div>
                </div>
                <a href="{{ route('publicacaos.visualizar', $publicacao->id) }}" class="btn btn-primary">Acessar</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
