<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Emissor;

class EmissorController extends Controller
{
    public function index(){
        $emissors = Emissor::all();
        return view('emissors/index', compact('emissors'));
    }

    public function adicionar(){
        return view('emissors/adicionar');
    }

    public function insert(Request $request){
        try {
            $dados = $request->except('_token');
            Emissor::create($dados);
            return redirect()->route('emissor')->with('mensagem', 'Emissor Cadastrado!');
        } catch (\Exception $e) {
            return redirect()->route('emissor')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function editar($id){
        $emissor = Emissor::where('id', $id)->first();
        return view('emissors/editar', compact('emissor'));
    }

    public function update(Request $request){
        try {
            $dados = $request->except('_token','emissor_id');
            Emissor::where('id', $request->emissor_id)->update($dados);
            return redirect()->route('emissor')->with('mensagem', 'Emissor Editado!');
        } catch (\Exception $e) {
            return redirect()->route('emissor')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function excluir($id){
        $emissor = Emissor::where('id', $id)->first();
        return view('emissors/excluir', compact('emissor'));
    }

    public function delete(Request $request){
        try {
            Emissor::where('id', $request->emissor_id)->delete();
            return redirect()->route('emissor')->with('mensagem', 'Emissor Excluído!');
        } catch (\Exception $e) {
            return redirect()->route('emissor')->with('mensagem_erro', $e->getMessage());
        }
    }
}
