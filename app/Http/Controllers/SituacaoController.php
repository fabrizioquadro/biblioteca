<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Situacao;

class SituacaoController extends Controller
{
    public function index(){
        $situacaos = Situacao::all();
        return view('situacaos/index', compact('situacaos'));
    }

    public function adicionar(){
        return view('situacaos/adicionar');
    }

    public function insert(Request $request){
        try {
            $dados = $request->except('_token');
            Situacao::create($dados);

            return redirect()->route('situacao')->with('mensagem', 'Situação Cadastrada');
        } catch (\Exception $e) {
            return redirect()->route('situacao')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function editar($id){
        $situacao = Situacao::where('id', $id)->first();
        return view('situacaos/editar', compact('situacao'));
    }

    public function update(Request $request){
        try {
            $dados = $request->except('_token','situacao_id');
            Situacao::where('id', $request->situacao_id)->update($dados);

            return redirect()->route('situacao')->with('mensagem', 'Situação Editada');
        } catch (\Exception $e) {
            return redirect()->route('situacao')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function excluir($id){
        $situacao = Situacao::where('id', $id)->first();
        return view('situacaos/excluir', compact('situacao'));
    }

    public function delete(Request $request){
        try {
            Situacao::where('id', $request->situacao_id)->delete();

            return redirect()->route('situacao')->with('mensagem', 'Situação Excluída');
        } catch (\Exception $e) {
            return redirect()->route('situacao')->with('mensagem_erro', $e->getMessage());
        }
    }
}
