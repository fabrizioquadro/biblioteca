@extends('layout.sistema')

@section('conteudo')
<div class="d-flex justify-content-between">
    <h4 class="card-title">Pesquisar</h4>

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
<form action="{{ route('pesquisar') }}" method="post">
    @csrf
    <div class="card card-border-shadow-primary mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="text" id="pesquisar" name="pesquisar"/>
                        <label for="pesquisar">Pesquisar:</label>
                    </div>
                </div>
            </div>
            <h6 class="card-title mt-5">Filtros</h6>
            <div class="row gy-4 mt-1">
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <select class="form-select" id="assunto_id" name="assunto_id">
                            <option value="">Opções</option>
                            @foreach($assuntos as $assunto)
                                <option value="{{ $assunto->id }}">{{ $assunto->nome }}</option>
                            @endforeach
                        </select>
                        <label for="assunto_id">Assunto:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <select class="form-select" id="tipo_id" name="tipo_id">
                            <option value="">Opções</option>
                            @foreach($tipos as $tipo)
                                <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
                            @endforeach
                        </select>
                        <label for="tipo_id">Tipo de Publicação:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <select class="form-select" id="emissor_id" name="emissor_id">
                            <option value="">Opções</option>
                            @foreach($emissors as $emissor)
                                <option value="{{ $emissor->id }}">{{ $emissor->nome }}</option>
                            @endforeach
                        </select>
                        <label for="emissor_id">Emissor:</label>
                    </div>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-6">
                    <div class="card card-border-shadow-primary mb-4">
                        <div class="card-body">
                            <h6 class="card-tilte">Emissão</h6>
                            <div class="row mt-2 gy-4 align-items-end">
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control" type="date" id="dt_inc_emissao" name="dt_inc_emissao"/>
                                        <label for="dt_inc_emissao">Data Início:</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control" type="date" id="dt_fn_emissao" name="dt_fn_emissao"/>
                                        <label for="dt_fn_emissao">Data Final:</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card card-border-shadow-primary mb-4">
                        <div class="card-body">
                            <h6 class="card-tilte">Publicação</h6>
                            <div class="row mt-2 gy-4 align-items-end">
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control" type="date" id="dt_inc_publicacao" name="dt_inc_publicacao"/>
                                        <label for="dt_inc_publicacao">Data Início:</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating form-floating-outline">
                                        <input class="form-control" type="date" id="dt_fn_publicacao" name="dt_fn_publicacao"/>
                                        <label for="dt_fn_publicacao">Data Final:</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-6 form-group">
                    <button type="submit" class="btn btn-primary me-2">Pesquisar</button>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
