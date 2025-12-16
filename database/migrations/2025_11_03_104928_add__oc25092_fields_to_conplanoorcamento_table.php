<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddOc25092FieldsToConplanoorcamentoTable extends Migration
{
     /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $filePath = 'database/migrations/2025_11_03_094010_add_conplanoorcamento_oc25092.json';
        $jsonDados = file_get_contents($filePath);
        
        $oDados = json_decode($jsonDados); 
        $this->contasInserir($oDados->Incluir);

    }

    private function contasInserir($contas)
    {
        $anos = DB::table('conaberturaexe')
                ->join('db_config', 'db_config.codigo', '=', 'conaberturaexe.c91_instit')
                ->join('db_usuarios', 'db_usuarios.id_usuario', '=', 'conaberturaexe.c91_id_usuario')
                ->join('cgm', 'cgm.z01_numcgm', '=', 'db_config.numcgm')
                ->where('c91_tipo', 1)
                ->where('c91_anousuorigem', '>=', 2025)
                ->whereIn('c91_situacao', [1, 2])
                ->where('c91_instit', 1)
                ->pluck('c91_anousudestino') 
                ->unique()                   
                ->sort()                    
                ->values(); 
               
                if (!$anos->contains(2025)) {
                    $anos->push(2025);
                }
                
                $anos = $anos->sort()->values();        
        foreach ($contas as $conta) {   

            $c60_codcon = DB::selectOne("SELECT nextval('conplanoorcamento_c60_codcon_seq')")->nextval;
     
            foreach ($anos as $anosinclusao) {

                DB::table('conplanoorcamento')->insert([
                    'c60_codcon' => $c60_codcon,
                    'c60_anousu' => $anosinclusao,
                    'c60_estrut' => str_pad($conta->Estrutural, 15, "0"),
                    'c60_descr' => substr(mb_strtoupper($conta->Descricao), 0, 50),
                    'c60_finali' => $conta->Finalidade,
                    'c60_codsis' => 0,
                    'c60_codcla' => 1,
                    'c60_consistemaconta' => 0,
                    'c60_identificadorfinanceiro' => 'N',
                    'c60_naturezasaldo' => 2,
                    'c60_funcao' => null
                ]);

                if ($conta->Tipo == 'Analitica') {
            
                        $existe = DB::table('conplanoorcamentoanalitica')
                            ->join('conplanoorcamento', function ($join) {
                                $join->on('conplanoorcamento.c60_codcon', '=', 'conplanoorcamentoanalitica.c61_codcon')
                                    ->whereColumn('conplanoorcamento.c60_anousu', '=', 'conplanoorcamentoanalitica.c61_anousu');
                            })
                            ->where('c60_estrut', 'LIKE', "{$conta->Estrutural}%")
                            ->where('c61_instit', 1)
                            ->where('c61_anousu', $anosinclusao)
                            ->exists();

                        if (!$existe) {
                            $c61_reduz = DB::selectOne("SELECT nextval('conplanoorcamentoanalitica_c61_reduz_seq')")->nextval;
                            
                            DB::table('conplanoorcamentoanalitica')->insert([
                                'c61_codcon' => $c60_codcon,
                                'c61_anousu' => $anosinclusao,
                                'c61_reduz' => $c61_reduz,
                                'c61_instit' => 1,
                                'c61_codigo' => $conta->Fonte
                            ]);

                            $this->insertVinculo($c60_codcon, $conta->VinculoPCASP, 1,$anosinclusao);
                        }
                    

                    $newelemento = str_pad($conta->Estrutural, 15, "0");
                    $orcexiste = DB::table('orcfontes')
                        ->where('o57_fonte', 'LIKE', "{$newelemento}%")
                        ->where('o57_anousu', $anosinclusao)
                        ->exists();
                    
                    if (!$orcexiste) {
                        DB::table('orcfontes')->insert([
                            'o57_codfon'  => $c60_codcon,
                            'o57_anousu'  => $anosinclusao,
                            'o57_fonte'=> $newelemento,
                            'o57_descr'   => substr(mb_strtoupper($conta->Descricao), 0, 50),
                            'o57_finali'  => $conta->Finalidade
                        ]);    
                    } 

                    $c21_sequencial = DB::selectOne("SELECT nextval('conplanoorcamentogrupo_c21_sequencial_seq')")->nextval;
                    DB::table('conplanoorcamentogrupo')->insert([
                        'c21_sequencial'=> $c21_sequencial,
                        'c21_anousu'  => $anosinclusao,
                        'c21_codcon'  => $c60_codcon,
                        'c21_congrupo'=> 16,
                        'c21_instit'  => 1,

                    ]);

                } else {
                    $newelemento = str_pad($conta->Estrutural, 15, "0");
                    $orcexistes = DB::table('orcfontes')
                        ->where('o57_fonte', 'LIKE', "{$newelemento}%")
                        ->where('o57_anousu', $anosinclusao)
                        ->exists();
                    if (!$orcexistes) {    
                        DB::table('orcfontes')->insert([
                            'o57_codfon'  => $c60_codcon,
                            'o57_anousu'  => $anosinclusao,
                            'o57_fonte'=> $newelemento,
                            'o57_descr'   => substr(mb_strtoupper($conta->Descricao), 0, 50),
                            'o57_finali'  => $conta->Finalidade
                        ]);
                    }
                }

               
            }
        }
    }

    private function insertVinculo($codconOrc, $estrutPcasp, $instit,$anosinclusao)
    {
        $contaPcasp = DB::table('conplano')
            ->where('c60_anousu', $anosinclusao)
            ->where('c60_estrut', 'LIKE', "45223%")
            ->first();

        if ($contaPcasp) {
            $existe = DB::table('conplanoconplanoorcamento')
                ->where('c72_conplanoorcamento', $codconOrc)
                ->where('c72_anousu', $anosinclusao)
                ->exists();

            if (!$existe) {
                $c72_sequencial = DB::selectOne("SELECT nextval('conplanoconplanoorcamento_c72_sequencial_seq')")->nextval;

                DB::table('conplanoconplanoorcamento')->insert([
                    'c72_sequencial' => $c72_sequencial,
                    'c72_conplano' => $contaPcasp->c60_codcon,
                    'c72_conplanoorcamento' => $codconOrc,
                    'c72_anousu' => $anosinclusao
                ]);
            }
        }
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
