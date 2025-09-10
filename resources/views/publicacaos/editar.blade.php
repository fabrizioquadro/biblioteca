@extends('layout.sistema')

@section('conteudo')
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/42.0.0/ckeditor5.css" />
<div class="d-flex justify-content-between">
    <h4 class="card-title">Editar Publicação</h4>
</div>
<hr>
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <form action="{{ route('publicacaos.update') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="publicacao_id" value="{{ $publicacao->id }}">
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="text" id="titulo" name="titulo" value="{{ $publicacao->titulo }}"/>
                        <label for="titulo">Título:</label>
                    </div>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <select required class="form-select" id="tipo_id" name="tipo_id">
                            <option value="">Opções</option>
                            @foreach($tipos as $tipo)
                                <option @if($tipo->id == $publicacao->tipo_id) selected @endif value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
                            @endforeach
                        </select>
                        <label for="tipo_id">Tipo de Publicação:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <select required class="form-select" id="emissor_id" name="emissor_id">
                            <option value="">Opções</option>
                            @foreach($emissors as $emissor)
                                <option @if($emissor->id == $publicacao->emissor_id) selected @endif value="{{ $emissor->id }}">{{ $emissor->nome }}</option>
                            @endforeach
                        </select>
                        <label for="emissor_id">Emissor:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <select required class="form-select" id="situacao_id" name="situacao_id">
                            <option value="">Opções</option>
                            @foreach($situacaos as $situacao)
                                <option @if($situacao->id == $publicacao->situacao_id) selected @endif value="{{ $situacao->id }}">{{ $situacao->nome }}</option>
                            @endforeach
                        </select>
                        <label for="situacao_id">Situação:</label>
                    </div>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="text" id="numero" name="numero" value="{{ $publicacao->numero }}"/>
                        <label for="numero">Número:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="date" id="dt_emissao" name="dt_emissao" value="{{ $publicacao->dt_emissao }}"/>
                        <label for="dt_emissao">Data Emissão:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="date" id="dt_publicacao" name="dt_publicacao" value="{{ $publicacao->dt_publicacao }}"/>
                        <label for="dt_publicacao">Data Publicação:</label>
                    </div>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-12 form-group">
                    <label for="">Ementa:</label>
                    <textarea name="ementa" id="ementa">{{ $publicacao->ementa }}</textarea>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <select required multiple class="form-select h-px-100" id="assuntos" name="assuntos[]">
                            @foreach($assuntos as $assunto)
                                <option @if($publicacao->assuntos()->where('assunto_id', $assunto->id)->count() > 0) selected @endif value="{{ $assunto->id }}">{{ $assunto->nome }}</option>
                            @endforeach
                        </select>
                        <label for="assuntos">Assuntos:</label>
                    </div>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <input class="form-control" type="file" multiple id="arquivos" name="arquivos[]"/>
                        <label for="arquivos">Novos Arquivos:</label>
                    </div>
                </div>
            </div>

            <h6 class="card-title mt-3">Arquivos Cadastrados</h6>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Arquivo</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($publicacao->arquivos as $arquivo)
                            <tr id="linha_arquivo_{{ $arquivo->id }}">
                                <td>{{ $arquivo->nome }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn p-0 dropdown-toggle hide-arrow show" data-bs-toggle="dropdown" aria-expanded="true">
                                            <i class="mdi mdi-dots-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu" data-popper-placement="bottom-end">
                                            <button class="dropdown-item waves-effect" onclick="excluir_arquivo({{$arquivo->id}})" type="button"><i class="mdi mdi-trash-can-outline me-1"></i> Excluir</button>
                                            <a class="dropdown-item waves-effect" href="/public/publicacaos/arquivos/{{ $publicacao->id.'/'.$arquivo->arquivo }}" target="_blank"><i class="mdi mdi-eye me-1"></i> Visualizar</a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <select multiple class="form-select h-px-100" id="links" name="links[]">
                            @foreach($publicacaos as $publi)
                                <option @if($publicacao->get_linl_publicacao($publi->id)) selected @endif value="{{ $publi->id }}">{{ $publi->titulo }}</option>
                            @endforeach
                        </select>
                        <label for="links">Links:</label>
                    </div>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-6 form-group">
                    <button type="submit" class="btn btn-primary me-2">Salvar</button>
                </div>
            </div>
        </form>
    </div>
</div>
<script type="importmap">
    {
        "imports": {
            "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/42.0.0/ckeditor5.js",
            "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/42.0.0/"
        }
    }
</script>
<script type="module">
    import {
        ClassicEditor,
        Essentials,
        Bold,
        Italic,
        Font,
        Alignment,
        Link,
        Paragraph
    } from 'ckeditor5';

    ClassicEditor.create( document.querySelector( '#ementa' ), {
        plugins: [ Essentials, Bold, Italic, Font, Paragraph, Alignment, Link ],
        toolbar: {
            items: [
                'undo', 'redo', '|', 'bold', 'italic', '|',
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor','Alignment','Link'
            ]
        }
    }).catch( error => {
        console.error( error );
    });
</script>
<script type="text/javascript">
function excluir_arquivo(arquivo_id){
    if(confirm('Tem certeza que deseja excluir este arquivo? Esta ação não poderá ser revertida.')){
        $.getJSON(
            '{{ route("publicacaos.excluir_arquivo") }}',
            {
                arquivo_id : arquivo_id
            },
            function(json){
                if(json.controle == 'true'){
                    document.getElementById('linha_arquivo_' + arquivo_id).remove();
                }
            }
        );
    }
}
</script>
@endsection
