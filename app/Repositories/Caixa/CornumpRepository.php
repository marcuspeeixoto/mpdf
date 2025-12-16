<?php

namespace App\Repositories\Caixa;

use App\Models\Caixa\Cornump;
use Illuminate\Support\Facades\DB;

class CornumpRepository {

    private Cornump $model;

    public function __construct()
    {
        $this->model = new Cornump;
    }

    public function insert(array $dados): array
    {
        return $this->model->create($dados)->toArray();
    }

    public function update(int $sequencial, array $dados): bool
    {
        return DB::table('cornump')->where('k12_id', $sequencial)->update($dados);
    }

    public function delete(int $sequencial): bool
    {
        return DB::table('cornump')->where('k12_id', $sequencial)->delete();
    }

    public function buscarSugestoesReceita(int $codigoReduzido, int $ano)
    {
        $sql ="
           SELECT
                DISTINCT
                case
                    when p2.k02_codigo is null 
                    then o2.k02_codigo
                    else p2.k02_codigo
                end as codigo,
                g.k02_drecei as descricao,

                case
                    when p.k02_codigo is null 
                    then o.k02_estorc
                    else p.k02_estpla
                end as estrutural,
                o70_codigo
            FROM
                cornump f
                INNER JOIN corrente r ON r.k12_id = f.k12_id
                AND r.k12_data = f.k12_data
                AND r.k12_autent = f.k12_autent
                INNER JOIN conplanoreduz c1 ON r.k12_conta = c1.c61_reduz
                AND c1.c61_anousu = EXTRACT(
                    YEAR
                    FROM
                        r.k12_data
                )
                INNER JOIN conplano ON c1.c61_codcon = c60_codcon
                AND c60_anousu = EXTRACT(
                    YEAR
                    FROM
                        r.k12_data
                )
                INNER JOIN tabrec g ON g.k02_codigo = f.k12_receit
                LEFT OUTER JOIN taborc o ON o.k02_codigo = g.k02_codigo
                AND o.k02_anousu = EXTRACT(
                    YEAR
                    FROM
                        r.k12_data
                )
                LEFT OUTER JOIN tabplan p ON p.k02_codigo = g.k02_codigo
                AND p.k02_anousu = EXTRACT(
                    YEAR
                    FROM
                        r.k12_data
                )
                LEFT OUTER JOIN taborc o2 ON o2.k02_codigo = g.k02_codigo
                AND o2.k02_anousu = " . db_getsession("DB_anousu") . "
                LEFT OUTER JOIN tabplan p2 ON p2.k02_codigo = g.k02_codigo
                AND p2.k02_anousu = " . db_getsession("DB_anousu"). "
                LEFT OUTER JOIN orcfontes on (o57_fonte, o57_anousu) = (o.k02_estorc, o.k02_anousu)
                LEFT OUTER JOIN orcreceita on (o70_codfon, o70_anousu) = (o57_codfon, o57_anousu)
            WHERE
                1 = 1
                AND c61_reduz IN ({$codigoReduzido})
                AND c61_anousu = {$ano}
                AND o70_codigo IS NOT NULL
                AND (p2.k02_codigo IS NOT NULL OR o2.k02_codigo IS NOT NULL) 
            ORDER BY 3, 1";
        return DB::select(DB::raw($sql));
    }
}