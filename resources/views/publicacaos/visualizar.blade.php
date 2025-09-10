@extends('layout.sistema')

@section('conteudo')
<div class="d-flex justify-content-between">
    <h4 class="card-title">{{ $publicacao->titulo }}</h4>
</div>
<div class="row mt-1">
    <div class="col-md-12 form-group">
        <strong>
            @foreach($publicacao->assuntos as $assunto)
            <a href="{{ route('pesquisar.assuntos', $assunto->id) }}">
                <span class="badge rounded-pill bg-label-primary">{{$assunto->nome}}</span>
            </a>
            @endforeach
        </strong>
    </div>
</div>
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
<hr>
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <h6 class="card-title">Ementa:</h6>
        {!! $publicacao->ementa !!}
    </div>
</div>
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <h6 class="card-title">Publicação:</h6>
        <div class="row gy-4">
            <div class="col-md-4 form-group">
                <label for="">Tipo:</label><br>
                <strong>{{ $publicacao->tipo->nome }}</strong>
            </div>
            <div class="col-md-4 form-group">
                <label for="">Emissor:</label><br>
                <strong>{{ $publicacao->emissor->nome }}</strong>
            </div>
            <div class="col-md-4 form-group">
                <label for="">Situação:</label><br>
                <strong>{{ $publicacao->situacao->nome }}</strong>
            </div>
        </div>
        <div class="row gy-4 mt-2">
            <div class="col-md-4 form-group">
                <label for="">Número:</label><br>
                <strong>{{ $publicacao->numero }}</strong>
            </div>
            <div class="col-md-4 form-group">
                <label for="">Data Emissão:</label><br>
                <strong>{{ dataDbForm($publicacao->dt_emissao) }}</strong>
            </div>
            <div class="col-md-4 form-group">
                <label for="">Data Publicação:</label><br>
                <strong>{{ dataDbForm($publicacao->dt_publicacao) }}</strong>
            </div>
        </div>
    </div>
</div>
@if($publicacao->arquivos()->count() > 0)
    <div class="card card-border-shadow-primary mb-4">
        <div class="card-body">
            <h6 class="card-title">Arquivos:</h6>
            <div class="table-responsive">
                <table class="table table-sm">
                    @foreach($publicacao->arquivos as $arquivo)
                        <tr>
                            <td>
                                <a target="_blank" href="/public/publicacaos/arquivos/{{ $publicacao->id.'/'.$arquivo->arquivo }}" style="text-decoration: none; color: #696969">{{ $arquivo->nome }}</a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endif
@if($publicacao->links()->count() > 0)
    <div class="card card-border-shadow-primary mb-4">
        <div class="card-body">
            <h6 class="card-title">Publicações Vinculadas:</h6>
            <div class="table-responsive">
                <table class="table table-sm">
                    @foreach($publicacao->links() as $publi)
                        <tr>
                            <td>
                                <a target="_blank" href="{{ route('publicacaos.visualizar', $publi->id) }}" style="text-decoration: none; color: #696969">{{ $publi->titulo }}</a>
                            </td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>
@endif
@endsection
