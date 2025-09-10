@extends('layout.sistema')

@section('conteudo')
<div class="d-flex justify-content-between">
    <h4 class="card-title">Editar Tipo de Publicação</h4>
</div>
<hr>
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <form action="{{ route('tipos.update') }}" method="post">
            @csrf
            <input type="hidden" name="tipo_id" value="{{ $tipo->id }}">
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="number" id="ordem" name="ordem" value="{{ $tipo->ordem }}"/>
                        <label for="ordem">Ordem:</label>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="text" id="nome" name="nome" value="{{ $tipo->nome }}"/>
                        <label for="nome">Nome:</label>
                    </div>
                </div>
                <div class="col-md-12 form-group">
                    <button type="submit" class="btn btn-primary me-2">Salvar</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
