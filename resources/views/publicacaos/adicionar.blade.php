@extends('layout.sistema')

@section('conteudo')
<link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/42.0.0/ckeditor5.css" />
<div class="d-flex justify-content-between">
    <h4 class="card-title">Adicionar Publicação</h4>
</div>
<hr>
<div class="card card-border-shadow-primary mb-4">
    <div class="card-body">
        <form action="{{ route('publicacaos.insert') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="text" id="titulo" name="titulo"/>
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
                                <option value="{{ $tipo->id }}">{{ $tipo->nome }}</option>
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
                                <option value="{{ $emissor->id }}">{{ $emissor->nome }}</option>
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
                                <option value="{{ $situacao->id }}">{{ $situacao->nome }}</option>
                            @endforeach
                        </select>
                        <label for="situacao_id">Situação:</label>
                    </div>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="text" id="numero" name="numero"/>
                        <label for="numero">Número:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="date" id="dt_emissao" name="dt_emissao"/>
                        <label for="dt_emissao">Data Emissão:</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-floating form-floating-outline">
                        <input required class="form-control" type="date" id="dt_publicacao" name="dt_publicacao"/>
                        <label for="dt_publicacao">Data Publicação:</label>
                    </div>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-12 form-group">
                    <label for="">Ementa:</label>
                    <textarea name="ementa" id="ementa"></textarea>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <select required multiple class="form-select h-px-100" id="assuntos" name="assuntos[]">
                            @foreach($assuntos as $assunto)
                                <option value="{{ $assunto->id }}">{{ $assunto->nome }}</option>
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
                        <label for="arquivos">Arquivos:</label>
                    </div>
                </div>
            </div>
            <div class="row mt-2 gy-4 align-items-end">
                <div class="col-md-12">
                    <div class="form-floating form-floating-outline">
                        <select multiple class="form-select h-px-100" id="links" name="links[]">
                            @foreach($publicacaos as $publicacao)
                                <option value="{{ $publicacao->id }}">{{ $publicacao->titulo }}</option>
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
@endsection
