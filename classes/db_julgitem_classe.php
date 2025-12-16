<?
//MODULO: Licitação fase de lances
//CLASSE DA ENTIDADE julgitem
class cl_julgitem
{
  // cria variaveis de erro
  var $rotulo          = null;
  var $query_sql       = null;
  var $numrows         = 0;
  var $numrows_incluir = 0;
  var $numrows_alterar = 0;
  var $numrows_excluir = 0;
  var $erro_status     = null;
  var $erro_sql        = null;
  var $erro_banco      = null;
  var $erro_msg        = null;
  var $erro_campo      = null;
  var $pagina_retorno  = null;

  // cria variaveis do arquivo
  var $l30_codigo         = NULL;
  var $l30_julgitemstatus = NULL;
  var $l30_orcamitem      = NULL;
  var $l30_numerolote     = NULL;

  // cria propriedade com as variaveis do arquivo
  var $campos = "
    l30_codigo = bigserial = Código do item em julgamento
    l30_julgitemstatus = int4 = Código status do item em julgamento
    l30_orcamitem = int4 = Código do item
    l30_numerolote = int4 = Código do lote";

  public function cl_julgitem()
  {
    $this->rotulo = new rotulo("julgitem");
    $this->pagina_retorno =  basename($GLOBALS["HTTP_SERVER_VARS"]["PHP_SELF"]);
  }

  public function erro($mostra, $retorna)
  {
    if (($this->erro_status == "0") || ($mostra == true && $this->erro_status != null)) {

      echo "<script>alert(\"" . $this->erro_msg . "\");</script>";

      if ($retorna == true) {
        echo "<script>location.href='" . $this->pagina_retorno . "'</script>";
      }

    }
  }

  public function atualizacampos($exclusao=false)
  {
    if ($exclusao==false) {

      $this->l30_codigo =         ($this->l30_codigo == ""?@$GLOBALS["HTTP_POST_VARS"]["l30_codigo"]:$this->l30_codigo);
      $this->l30_julgitemstatus = ($this->l30_julgitemstatus == ""?@$GLOBALS["HTTP_POST_VARS"]["l30_julgitemstatus"]:$this->l30_julgitemstatus);
      $this->l30_orcamitem =      ($this->l30_orcamitem == ""?@$GLOBALS["HTTP_POST_VARS"]["l30_orcamitem"]:$this->l30_orcamitem);
      $this->l30_numerolote =     ($this->l30_numerolote == ""?@$GLOBALS["HTTP_POST_VARS"]["l30_numerolote"]:$this->l30_numerolote);
    
    } else {

      $this->l30_orcamitem =  ($this->l30_orcamitem == ""?@$GLOBALS["HTTP_POST_VARS"]["l30_orcamitem"]:$this->l30_orcamitem);
    
    }
  }

  public function excluir($l30_orcamitem = null, $dbwhere = null)
  {
    $sql = " delete from licitacao.julgitem where ";
    $sql2 = "";

    if (empty($dbwhere)) {

      if (!empty($l30_orcamitem)) {

        if (!empty($sql2)) {
          $sql2 .= " and ";
        }

        $sql2 .= " l30_orcamitem = $l30_orcamitem ";
      }

    } else {

      $sql2 = $dbwhere;

    }

    $result = db_query($sql . $sql2);

    if ($result == false) {

      $this->erro_banco = str_replace("\n", "", @pg_last_error());
      $this->erro_sql   = "#56GF - Valores dos itens do orçamento não excluído. Exclusão abortada.\\n";
      $this->erro_sql .= "Valores: " . $l30_orcamitem;
      $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
      $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador1: \\n\\n " . $this->erro_banco . " \\n"));
      $this->erro_status = "0";
      $this->numrows_excluir = 0;
      
      return false;

    } else {

      if (pg_affected_rows($result) == 0) {

        $this->erro_banco = "";
        $this->erro_sql = "#66GF - Valores dos itens do orçamento não encontrado. Exclusão não efetuada.\\n";
        $this->erro_sql .= "Valores: " . $l30_orcamitem;
        $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
        $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador2: \\n\\n " . $this->erro_banco . " \\n"));
        $this->erro_status = "1";
        $this->numrows_excluir = 0;

        return false;

      } else {
        
        $this->erro_banco = "";
        $this->erro_sql = "Exclusão efetuada com sucesso\\n";
        $this->erro_sql .= "Valores: " . $l30_orcamitem;
        $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
        $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador: \\n\\n " . $this->erro_banco . " \\n"));
        $this->erro_status = "1";
        $this->numrows_excluir = pg_affected_rows($result);

        $resmanut = db_query("select nextval('db_manut_log_manut_sequencial_seq') as seq");
        $seq   = pg_result($resmanut, 0, 0);

        $result = db_query("
          insert into db_manut_log values(
            $seq,
            'l30_codigo: " . $this->l30_codigo . 
              " l30_julgitemstatus: " . $this->l30_julgitemstatus . 
              " l30_orcamitem:" . $this->l30_orcamitem . 
              " l30_numerolote:" . $this->l30_numerolote . 
              "'," . db_getsession('DB_datausu') . 
              "," . db_getsession('DB_id_usuario') . 
              ",863,3)
        ");

        return true;

      }
    }
  }

  public function sql_record($sql)
  {
    $result = db_query($sql);

    if (!$result) {
      $this->numrows    = 0;
      $this->erro_banco = str_replace("\n","",@pg_last_error());
      $this->erro_sql   = "Erro ao selecionar os registros.";
      $this->erro_msg   = "Usuário: \\n\\n ".$this->erro_sql." \\n\\n";
      $this->erro_msg   .=  str_replace('"',"",str_replace("'","",  "Administrador: \\n\\n ".$this->erro_banco." \\n"));
      $this->erro_status = "0";
      return false;
    }

    $this->numrows = pg_num_rows($result);

    if ($this->numrows == 0) {
      $this->erro_banco = "";
      $this->erro_sql   = "Record Vazio na Tabela:julgitem";
      $this->erro_msg   = "Usuário: \\n\\n ".$this->erro_sql." \\n\\n";
      $this->erro_msg   .=  str_replace('"',"",str_replace("'","",  "Administrador: \\n\\n ".$this->erro_banco." \\n"));
      $this->erro_status = "0";
      return false;
    }

    return $result;
  }

  // funcao do sql
  public function sql_query_file($l30_orcamitem = null, $campos = "*", $ordem = null, $dbwhere = "")
  {
    $sql  = "select {$campos} ";
    $sql .= "  from julgitem ";

    $sql2 = "";

    if (empty($dbwhere)) {

      if (!empty($l30_orcamitem)) {
        $sql2 .= " where julgitem.l30_orcamitem = $l30_orcamitem ";
      }

    } else if (!empty($dbwhere)) {
      $sql2 = " where $dbwhere";
    }

    $sql .= $sql2;
    
    if (!empty($ordem)) {
      $sql .= " order by {$ordem}";
    }
    
    return $sql;
  }
}
