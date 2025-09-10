<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tipo;

class TipoController extends Controller
{
    public function index(){
        $tipos = Tipo::all()->sortBy('ordem');
        return view('tipos/index', compact('tipos'));
    }

    public function adicionar(){
        return view('tipos/adicionar');
    }

    public function insert(Request $request){
        try {
            $dados = $request->except('_token');
            Tipo::create($dados);

            return redirect()->route('tipos')->with('mensagem', 'Tipo de Publicação Cadastrado!');
        } catch (\Exception $e) {
            return redirect()->route('tipos')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function editar($id){
        $tipo = Tipo::where('id', $id)->first();
        return view('tipos/editar', compact('tipo'));
    }

    public function update(Request $request){
        try {
            $dados = $request->except('_token','tipo_id');
            Tipo::where('id', $request->tipo_id)->update($dados);

            return redirect()->route('tipos')->with('mensagem', 'Tipo de Publicação Editado!');
        } catch (\Exception $e) {
            return redirect()->route('tipos')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function excluir($id){
        $tipo = Tipo::where('id', $id)->first();
        return view('tipos/excluir', compact('tipo'));
    }

    public function delete(Request $request){
        try {
            Tipo::where('id', $request->tipo_id)->delete();

            return redirect()->route('tipos')->with('mensagem', 'Tipo de Publicação Excluída!');
        } catch (\Exception $e) {
            return redirect()->route('tipos')->with('mensagem_erro', $e->getMessage());
        }

    }
}
