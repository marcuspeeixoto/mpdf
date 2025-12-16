<?php

/**
 * Aviso:
 * Esta migration foi convertida para uma classe anônima (`return new class`) 
 * para evitar conflitos de nomes de classe com outra migration existente.
 *
 * A partir do Laravel 8.37, o uso de migrations anônimas é suportado e recomendado.
 * Como esta migration já foi executada e registrada na tabela `migrations`, 
 * essa alteração é segura e **não impacta o histórico nem sua execução** uma vez que a
 * classe anônima não necessita que haja alterações em seu nome de arquivo.
 *
 * O erro de conflito ocorre porque Laravel carrega todas as migrations e,
 * ao encontrar duas classes com o mesmo nome (mesmo em arquivos diferentes),
 * lança erro de classe duplicada. Isso não é evitado apenas pelo nome do arquivo,
 * pois o autoload do PHP considera o nome da classe em si.
 *
 * Usar `return new class` elimina esse problema e mantém o arquivo intacto.
 * Recomenda-se utilizar esse formato em novas migrations para evitar conflitos futuros.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $data = [
            ['l31_label' => 'Frustrado', 'l31_desc' => 'O item não foi cotado e não recebeu nenhum lance por nenhum fornecedor.']
        ];

        foreach ($data as &$item) {
            $item['l31_label'] = mb_convert_encoding($item['l31_label'], 'UTF-8', 'ISO-8859-1');
            $item['l31_desc'] = mb_convert_encoding($item['l31_desc'], 'UTF-8', 'ISO-8859-1');
        }

        DB::table('licitacao.julgitemstatus')->insert($data);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('licitacao.julgitemstatus')->whereIn('l31_label', [
            mb_convert_encoding('Frustrado', 'UTF-8', 'ISO-8859-1')
        ])->delete();
    }
};
