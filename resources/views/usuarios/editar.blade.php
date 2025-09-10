@extends('layout.sistema')

@section('conteudo')
<div class="d-flex justify-content-between">
    <h4 class="card-title">Editar Usuário</h4>
</div>
<hr>
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <form action="{{ route('usuarios.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="user_id" value="{{ $user->id }}">
            <div class="row mt-2 gy-4">
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="text" id="nome" name="nome" value="{{ $user->nome }}"/>
                        <label for="nome">Nome:</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="email" id="email" name="email" value="{{ $user->email }}"/>
                        <label for="email">E-mail:</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <select required id="tipo" name='tipo' class="select2 form-select">
                            <option value="">Opções</option>
                            <option @if($user->tipo == "Administrador") selected @endif value="Administrador">Administrador</option>
                            <option @if($user->tipo == "Aluno") selected @endif value="Aluno">Aluno</option>
                        </select>
                        <label for="tipo">Tipo:</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <select required id="situacao" name='situacao' class="select2 form-select">
                            <option value="">Opções</option>
                            <option @if($user->situacao == "Ativo") selected @endif value="Ativo">Ativo</option>
                            <option @if($user->situacao == "Inativo") selected @endif value="Inativo">Inativo</option>
                        </select>
                        <label for="situacao">Situação:</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="file" id="imagem" name="imagem"/>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary me-2">Salvar</button>
            </div>
        </form>
    </div>
</div>
@endsection
