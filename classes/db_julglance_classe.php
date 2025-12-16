<?
//MODULO: Licitação fase de lances
//CLASSE DA ENTIDADE julglance
class cl_julglance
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
  var $l32_codigo    = NULL;
  var $l32_julgitem  = NULL;
  var $l32_julgforne = NULL;
  var $l32_lance     = NULL;

  // cria propriedade com as variaveis do arquivo
  var $campos = "
    l32_codigo = bigserial = Código do lance deste fornecedor
    l32_julgitem = int4 = Código do julgamento do item no orçamento
    l32_julgforne = int4 = Código do fornecedor no julgamento do item no orçamento
    l32_lance = float8 = Valor lance";

  public function cl_julglance()
  {
    $this->rotulo = new rotulo("julglance");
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

      $this->l32_codigo =         ($this->l32_codigo == ""?@$GLOBALS["HTTP_POST_VARS"]["l32_codigo"]:$this->l32_codigo);
      $this->l32_julgitem =       ($this->l32_julgitem == ""?@$GLOBALS["HTTP_POST_VARS"]["l32_julgitem"]:$this->l32_julgitem);
      $this->l32_julgforne =      ($this->l32_julgforne == ""?@$GLOBALS["HTTP_POST_VARS"]["l32_julgforne"]:$this->l30_orcamitem);
      $this->l32_lance =          ($this->l32_lance == ""?@$GLOBALS["HTTP_POST_VARS"]["l32_lance"]:$this->l32_lance);
    
    } else {

      $this->l32_julgforne =  ($this->l32_julgforne == ""?@$GLOBALS["HTTP_POST_VARS"]["l32_julgforne"]:$this->l32_julgforne);
    
    }
  }

  public function excluir($l32_julgforne = null, $dbwhere = null)
  {
    $sql = " delete from julglance where ";
    $sql2 = "";

    if (empty($dbwhere)) {

      if (!empty($l32_julgforne)) {

        if (!empty($sql2)) {
          $sql2 .= " and ";
        }

        $sql2 .= " l32_julgforne = $l32_julgforne ";
      }

    } else {

      $sql2 = $dbwhere;

    }

    $result = db_query($sql . $sql2);

    if ($result == false) {

      $this->erro_banco = str_replace("\n", "", @pg_last_error());
      $this->erro_sql   = "#56GF - Valores dos itens do orçamento nao Excluído. Exclusão Abortada.\\n";
      $this->erro_sql .= "Valores: " . $l32_julgforne;
      $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
      $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador1: \\n\\n " . $this->erro_banco . " \\n"));
      $this->erro_status = "0";
      $this->numrows_excluir = 0;

      return false;

    } else {

      if (pg_affected_rows($result) == 0) {

        $this->erro_banco = "";
        $this->erro_sql = "#66GF - Valores dos itens do orçamento nao Encontrado. Exclusão não Efetuada.\\n";
        $this->erro_sql .= "Valores: " . $l32_julgforne;
        $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
        $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador2: \\n\\n " . $this->erro_banco . " \\n"));
        $this->erro_status = "1";
        $this->numrows_excluir = 0;

        return false;

      } else {
        
        $this->erro_banco = "";
        $this->erro_sql = "Exclusão efetuada com Sucesso\\n";
        $this->erro_sql .= "Valores: " . $l32_julgforne;
        $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
        $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador: \\n\\n " . $this->erro_banco . " \\n"));
        $this->erro_status = "1";
        $this->numrows_excluir = pg_affected_rows($result);

        $resmanut = db_query("select nextval('db_manut_log_manut_sequencial_seq') as seq");
        $seq   = pg_result($resmanut, 0, 0);

        $result = db_query("
          insert into db_manut_log values(
            $seq,
            'l32_codigo: " . $this->l32_codigo . 
              " l32_julgitem: " . $this->l32_julgitem . 
              " l32_julgforne:" . $this->l32_julgforne . 
              " l32_lance:" . $this->l32_lance . 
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
      $this->erro_sql   = "Record Vazio na Tabela:julglance";
      $this->erro_msg   = "Usuário: \\n\\n ".$this->erro_sql." \\n\\n";
      $this->erro_msg   .=  str_replace('"',"",str_replace("'","",  "Administrador: \\n\\n ".$this->erro_banco." \\n"));
      $this->erro_status = "0";
      return false;
    }

    return $result;
  }

  // funcao do sql
  public function sql_query_file($l32_julgforne = null, $campos = "*", $ordem = null, $dbwhere = "")
  {
    $sql  = "select {$campos} ";
    $sql .= "  from julglance ";

    $sql2 = "";

    if (empty($dbwhere)) {

      if (!empty($l32_julgforne)) {
        $sql2 .= " where julglance.l32_julgforne = $l32_julgforne ";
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
