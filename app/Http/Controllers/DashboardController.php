<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assunto;
use App\Models\Tipo;
use App\Models\Emissor;

class DashboardController extends Controller
{
    public function index(){
        $assuntos = Assunto::all()->sortBy('nome');
        $tipos = Tipo::all()->sortBy('nome');
        $emissors = Emissor::all()->sortBy('nome');
        return view('dashboard/index', compact('assuntos','tipos','emissors'));
    }

    public function perfil(){
        $user = auth()->user();
        return view('dashboard/perfil', compact('user','assuntos','tipos','emissors'));
    }

    public function atualizar_foto(Request $request){
        try {
            $user = auth()->user();
            if($request->hasFile('imagem') && $request->file('imagem')->isValid()){
                $imagem = $request->imagem;
                $extensao = $imagem->extension();

                $nmImagem = $user->id.".".$extensao;
                $request->imagem->move(public_path('img/users'), $nmImagem);

                $user->imagem = $nmImagem;
                $user->save();
            }
            return redirect()->route('perfil')->with('mensagem', 'Foto Atualizada!');
        } catch (\Exception $e) {
            return redirect()->route('perfil')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function update(Request $request){
        try {
            $user = auth()->user();
            $user->nome = $request->nome;
            $user->email = $request->email;
            $user->save();

            return redirect()->route('perfil')->with('mensagem', 'Perfil Atualizado!');


        } catch (\Exception $e) {
            return redirect()->route('perfil')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function alterar_senha(){
        $user = auth()->user();
        return view('dashboard/alterar_senha', compact('user'));
    }

    public function alterar_senha_update(Request $request){
        try {
            $user = auth()->user();
            $user->password = bcrypt($request->password);
            $user->save();

            return redirect()->route('perfil')->with('mensagem', 'Senha Alterada');
        } catch (\Exception $e) {
            return redirect()->route('perfil')->with('mensagem_erro', $e->getMessage());
        }
    }

    public function resetar_foto_perfil(){
        try {
            $user = auth()->user();
            $user->imagem = null;
            $user->save();

            return redirect()->route('perfil')->with('mensagem', 'Imagem Excluída!');
        } catch (\Exception $e) {
            return redirect()->route('perfil')->with('mensagem_erro', $e->getMessage());
        }

    }
}
