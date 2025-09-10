<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Publicacao;
use App\Models\Emissor;
use App\Models\Situacao;
use App\Models\Assunto;
use App\Models\Tipo;
use App\Models\Arquivo;
use App\Models\Link;

class PublicacaoController extends Controller
{
    public function index(){
        $publicacaos = Publicacao::all();
        return view('publicacaos/index', compact('publicacaos'));
    }

    public function adicionar(){
        $situacaos = Situacao::all()->sortBy('nome');
        $emissors = Emissor::all()->sortBy('nome');
        $assuntos = Assunto::all()->sortBy('nome');
        $tipos = Tipo::all()->sortBy('nome');
        $publicacaos = Publicacao::all()->sortBy('titulo');

        return view('publicacaos/adicionar', compact('situacaos','emissors',
        'assuntos','tipos','publicacaos'));
    }

    public function insert(Request $request){
        try {
            $dados = [
                'tipo_id' => $request->tipo_id,
                'emissor_id' => $request->emissor_id,
                'situacao_id' => $request->situacao_id,
                'titulo' => $request->titulo,
                'ementa' => $request->ementa,
                'dt_emissao' => $request->dt_emissao,
                'dt_publicacao' => $request->dt_publicacao,
                'numero' => $request->numero,
            ];

            $publicacao = Publicacao::create($dados);

            $publicacao->assuntos()->sync($request->assuntos);

            if($request->arquivos){
                foreach($request->arquivos as $arquivo){
                    if($arquivo->isValid()){
                        $extensao = $arquivo->extension();
                        $nm_arquivo = str_replace(".$extensao", "", $arquivo->getClientOriginalName());

                        $arquivo->move(public_path('publicacaos/arquivos/'.$publicacao->id), $nm_arquivo.".".$extensao);

                        $dados = [
                            'publicacao_id' => $publicacao->id,
                            'nome' => $nm_arquivo,
                            'arquivo' => $nm_arquivo.".".$extensao,
                        ];

                        Arquivo::create($dados);
                    }
                }
            }

            if($request->links){
                foreach($request->links as $link){
                    $dados = [
                        'publicacao1_id' => $publicacao->id,
                        'publicacao2_id' => $link,
                    ];
                    Link::create($dados);
                }
            }

            return redirect()->route('publicacaos')->with('mensagem', 'Publicação Cadastrada');
        } catch (\Exception $e) {
            return redirect()->route('publicacaos')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function editar($id){
        $publicacao = Publicacao::where('id', $id)->first();
        $situacaos = Situacao::all()->sortBy('nome');
        $emissors = Emissor::all()->sortBy('nome');
        $assuntos = Assunto::all()->sortBy('nome');
        $tipos = Tipo::all()->sortBy('nome');
        $publicacaos = Publicacao::where('id','<>',$publicacao->id)->orderBy('titulo')->get();

        return view('publicacaos/editar', compact('situacaos','emissors',
        'assuntos','tipos','publicacaos','publicacao'));
    }

    public function excluir_arquivo(){
        Arquivo::where('id', $_GET['arquivo_id'])->delete();
        $retorno['controle'] = 'true';
        echo json_encode($retorno);
    }

    public function update(Request $request){
        try {
            $dados = [
                'tipo_id' => $request->tipo_id,
                'emissor_id' => $request->emissor_id,
                'situacao_id' => $request->situacao_id,
                'titulo' => $request->titulo,
                'ementa' => $request->ementa,
                'dt_emissao' => $request->dt_emissao,
                'dt_publicacao' => $request->dt_publicacao,
                'numero' => $request->numero,
            ];

            Publicacao::where('id', $request->publicacao_id)->update($dados);

            $publicacao = Publicacao::where('id', $request->publicacao_id)->first();

            $publicacao->assuntos()->sync($request->assuntos);

            if($request->arquivos){
                foreach($request->arquivos as $arquivo){
                    if($arquivo->isValid()){
                        $extensao = $arquivo->extension();
                        $nm_arquivo = str_replace(".$extensao", "", $arquivo->getClientOriginalName());

                        $arquivo->move(public_path('publicacaos/arquivos/'.$publicacao->id), $nm_arquivo.".".$extensao);

                        $dados = [
                            'publicacao_id' => $publicacao->id,
                            'nome' => $nm_arquivo,
                            'arquivo' => $nm_arquivo.".".$extensao,
                        ];

                        Arquivo::create($dados);
                    }
                }
            }

            Link::where('publicacao1_id', $publicacao->id)->delete();
            Link::where('publicacao2_id', $publicacao->id)->delete();

            if($request->links){
                foreach($request->links as $link){
                    $dados = [
                        'publicacao1_id' => $publicacao->id,
                        'publicacao2_id' => $link,
                    ];
                    Link::create($dados);
                }
            }

            return redirect()->route('publicacaos')->with('mensagem', 'Publicação Editada');
        } catch (\Exception $e) {
            return redirect()->route('publicacaos')->with('mensagem_erro', $e->getMessage());
        }

    }

    public function visualizar($id){
        $publicacao = Publicacao::where('id', $id)->first();

        return view('publicacaos/visualizar', compact('publicacao'));
    }

}
