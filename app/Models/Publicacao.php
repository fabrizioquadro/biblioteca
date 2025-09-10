<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publicacao extends Model
{
    use HasFactory;

    protected $fillable = [
        'tipo_id',
        'emissor_id',
        'situacao_id',
        'titulo',
        'ementa',
        'dt_emissao',
        'dt_publicacao',
        'numero',
    ];

    public function tipo(){
        return $this->belongsTo(Tipo::class);
    }

    public function emissor(){
        return $this->belongsTo(Emissor::class);
    }

    public function situacao(){
        return $this->belongsTo(Situacao::class);
    }

    public function assuntos(){
        return $this->belongsToMany(Assunto::class);
    }

    public function get_linl_publicacao($publicacao_id){
        $sql = "SELECT * FROM links WHERE (publicacao1_id=? AND publicacao2_id=?) OR
        (publicacao1_id=? AND publicacao2_id=?)";
        $array = [$this->id,$publicacao_id,$publicacao_id,$this->id];

        $retorno = \DB::select($sql, $array);
        if(count($retorno) > 0){
            return true;
        }
        else{
            return false;
        }
    }

    public function arquivos(){
        return $this->hasMany(Arquivo::class);
    }

    public function links(){
        $res = Link::where('publicacao1_id', $this->id)
        ->orWhere('publicacao2_id', $this->id)
        ->get();

        $in = array();
        foreach($res as $linha){
            if($linha->publicacao1_id == $this->id){
                $in[] = $linha->publicacao2_id;
            }
            else{
                $in[] = $linha->publicacao1_id;
            }
        }

        return SELF::whereIn('id', $in)->get();
    }

    public static function pesquisar($dados_pesquisa){
        $array = array();

        $sql = "SELECT * FROM publicacaos WHERE 1=1";

        if(isset($dados_pesquisa['tipo_id'])){
            $sql .= " AND tipo_id=?";
            $array[] = $dados_pesquisa['tipo_id'];
        }

        if(isset($dados_pesquisa['emissor_id'])){
            $sql .= " AND emissor_id=?";
            $array[] = $dados_pesquisa['emissor_id'];
        }

        if(isset($dados_pesquisa['dt_inc_emissao'])){
            $sql .= " AND dt_emissao>=?";
            $array[] = $dados_pesquisa['dt_inc_emissao'];
        }

        if(isset($dados_pesquisa['dt_fn_emissao'])){
            $sql .= " AND dt_emissao<=?";
            $array[] = $dados_pesquisa['dt_fn_emissao'];
        }

        if(isset($dados_pesquisa['dt_inc_publicacao'])){
            $sql .= " AND dt_publicacao>=?";
            $array[] = $dados_pesquisa['dt_inc_publicacao'];
        }

        if(isset($dados_pesquisa['dt_fn_publicacao'])){
            $sql .= " AND dt_publicacao>=?";
            $array[] = $dados_pesquisa['dt_fn_publicacao'];
        }

        if(isset($dados_pesquisa['pesquisar'])){
            $sql .= " AND (titulo LIKE ? OR ementa LIKE ?)";
            $array[] = '%'.$dados_pesquisa['pesquisar'].'%';
            $array[] = '%'.$dados_pesquisa['pesquisar'].'%';
        }

        $publicacaos = \DB::select($sql, $array);

        //vamos analizar se foi escolhido o assunto
        $in = array();
        if(isset($dados_pesquisa['assunto_id'])){
            foreach ($publicacaos as $publi) {
                $array = array();
                $sql = "SELECT * FROM assunto_publicacao WHERE
                assunto_id=? AND publicacao_id=?";
                $array[] = $dados_pesquisa['assunto_id'];
                $array[] = $publi->id;

                $res = \DB::select($sql, $array);
                if(count($res) > 0){
                    $in[] = $publi->id;
                }
            }
        }
        else{
            foreach ($publicacaos as $publi) {
                $in[] = $publi->id;
            }
        }

        return SELF::whereIn('id', $in)->get();
    }
}
