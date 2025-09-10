<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assunto;

class AssuntoController extends Controller
{
    public function index(){
        $assuntos = Assunto::all();
        return view('assuntos/index', compact('assuntos'));
    }

    public function adicionar(){
        return view('assuntos/adicionar');
    }

    public function insert(Request $request){
        try {
            $dados = $request->except('_token');
            Assunto::create($dados);

            return redirect()->route('assuntos')->with('mensagem', 'Assunto Cadastrado');
        } catch (\Exception $e) {
            return redirect()->route('assuntos')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function editar($id){
        $assunto = Assunto::where('id', $id)->first();
        return view('assuntos/editar', compact('assunto'));
    }

    public function update(Request $request){
        try {
            $dados = $request->except('_token','assunto_id');
            Assunto::where('id', $request->assunto_id)->update($dados);

            return redirect()->route('assuntos')->with('mensagem', 'Assunto Editado');
        } catch (\Exception $e) {
            return redirect()->route('assuntos')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function excluir($id){
        $assunto = Assunto::where('id', $id)->first();
        return view('assuntos/excluir', compact('assunto'));
    }

    public function delete(Request $request){
        try {
            Assunto::where('id', $request->assunto_id)->delete();

            return redirect()->route('assuntos')->with('mensagem', 'Assunto Excluído');
        } catch (\Exception $e) {
            return redirect()->route('assuntos')->with('mensagem_erro', $e->getMessage());
        }
    }

}
