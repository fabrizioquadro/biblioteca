<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Publicacao;

class PesquisarController extends Controller
{
    public function index(Request $request){
        $dados_pesquisa = $request->except('_token');

        $publicacaos = Publicacao::pesquisar($dados_pesquisa);
        return view('pesquisar/index', compact('publicacaos'));
    }

    public function assuntos($id){
        $dados_pesquisa['assunto_id'] = $id;

        $publicacaos = Publicacao::pesquisar($dados_pesquisa);
        return view('pesquisar/index', compact('publicacaos'));
    }
}
