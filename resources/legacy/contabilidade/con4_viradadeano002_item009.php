<?php
/*
 *     E-cidade Software Publico para Gestao Municipal
 *  Copyright (C) 2014  DBselller Servicos de Informatica
 *                            www.dbseller.com.br
 *                         e-cidade@dbseller.com.br
 *
 *  Este programa e software livre; voce pode redistribui-lo e/ou
 *  modifica-lo sob os termos da Licenca Publica Geral GNU, conforme
 *  publicada pela Free Software Foundation; tanto a versao 2 da
 *  Licenca como (a seu criterio) qualquer versao mais nova.
 *
 *  Este programa e distribuido na expectativa de ser util, mas SEM
 *  QUALQUER GARANTIA; sem mesmo a garantia implicita de
 *  COMERCIALIZACAO ou de ADEQUACAO A QUALQUER PROPOSITO EM
 *  PARTICULAR. Consulte a Licenca Publica Geral GNU para obter mais
 *  detalhes.
 *
 *  Voce deve ter recebido uma copia da Licenca Publica Geral GNU
 *  junto com este programa; se nao, escreva para a Free Software
 *  Foundation, Inc., 59 Temple Place, Suite 330, Boston, MA
 *  02111-1307, USA.
 *
 *  Copia da licenca no diretorio licenca/licenca_en.txt
 *                                licenca/licenca_pt.txt
 */

 use Illuminate\Support\Facades\DB;
 
 // Para garantir que nao houve erros em outros itens
 if ($sqlerro == false) {
 
     try {
 
         // PERMISSÕES DE USUÁRIOS (tabela configuracoes.db_permissao)
         $usuarios = DB::table('configuracoes.db_permissao')
             ->select('id_usuario')
             ->distinct()
             ->where('anousu', $anoorigem)
             ->get();
 
         if ($usuarios->isEmpty()) {
 
             // Não existem permissões no exercício de origem: registra log em contabilidade.db_viradaitemlog
             DB::table('contabilidade.db_viradaitemlog')->insert([
                 'c35_log'           => "Não existem Permissões de usuário para o exercício {$anoorigem}",
                 'c35_codarq'        => 174,
                 'c35_db_viradaitem' => $cldb_viradaitem->c31_sequencial,
                 'c35_data'          => date("Y-m-d"),
                 'c35_hora'          => date("H:i"),
             ]);
 
         } else {
 
             $totalUsuarios = count($usuarios);
 
             // 1) Exclui permissões no ano destino para garantir reprocessamento
             DB::table('configuracoes.db_permissao')
                 ->where('anousu', $anodestino)
                 ->delete();

             foreach ($usuarios as $indice => $rowUsuario) {
 
                 $idUsuario = $rowUsuario->id_usuario;
 
                 // Termômetro de progresso (mantido igual ao legado)
                 db_atutermometro($indice, $totalUsuarios, 'termometroitem', 1, $sMensagemTermometroItem);
 
 
                 // 2) Busca permissões de origem para o usuário
                 $permissoesOrigem = DB::table('configuracoes.db_permissao')
                     ->where('id_usuario', $idUsuario)
                     ->where('anousu', $anoorigem)
                     ->get();
 
                 // 3) Inclui no ano destino, evitando duplicar por (usuario, item, anousu)
                 foreach ($permissoesOrigem as $permissao) {
 
                     $jaExiste = DB::table('configuracoes.db_permissao')
                         ->where('id_usuario', $permissao->id_usuario)
                         ->where('id_item',    $permissao->id_item)
                         ->where('anousu',     $anodestino)
                         ->exists();
 
                     if (!$jaExiste) {
 
                         DB::table('configuracoes.db_permissao')->insert([
                             'id_usuario'     => $permissao->id_usuario,
                             'id_item'        => $permissao->id_item,
                             'permissaoativa' => $permissao->permissaoativa,
                             'anousu'         => $anodestino,
                             'id_instit'      => $permissao->id_instit,
                             'id_modulo'      => $permissao->id_modulo,
                         ]);
                     }
                 }
             } 
         }
 
         // Limpa cache de menu (mesmo comportamento do legado)
         if (class_exists('DBMenu') && method_exists('DBMenu', 'limpaCache')) {
             DBMenu::limpaCache();
         }
 
     } catch (\Exception $e) {
 
         $sqlerro   = true;
         $erro_msg .= "Erro ao processar permissões de usuário na virada de exercício: " . $e->getMessage();
     }
 }