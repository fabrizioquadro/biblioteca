@extends('layout.sistema')

@section('conteudo')
<div class="d-flex justify-content-between">
    <h4 class="card-title">Excluir Tipo de Publicação</h4>
</div>
<hr>
<div class="card card-border-shadow-danger mb-4">
    <div class="card-body">
        <form action="{{ route('tipos.delete') }}" method="post">
            @csrf
            <input type="hidden" name="tipo_id" value="{{ $tipo->id }}">
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-12">
                    <p>Tem certeza que deseja excluir o tipo de publicação {{ $tipo->nome }}?</p>
                </div>
                <div class="col-md-12 form-group">
                    <button type="submit" class="btn btn-danger me-2">Excluir</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
