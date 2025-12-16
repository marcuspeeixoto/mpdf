<?
//MODULO: Licitação fase de lances
//CLASSE DA ENTIDADE julgfornehist
class cl_julgfornehist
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
  var $l36_codigo    = NULL;
  var $l36_julgforne  = NULL;
  var $l36_julgfornestatus = NULL;
  var $l36_motivo     = NULL;

  // cria propriedade com as variaveis do arquivo
  var $campos = "
    l36_codigo = bigserial = Código do orcamento deste fornecedor
    l36_julgforne = int4 = Código sequencial do item no orçamento
    l36_julgfornestatus = int4 = Valor orçado
    l36_motivo = text = Valor orçado";

  public function cl_julgfornehist()
  {
    $this->rotulo = new rotulo("julgfornehist");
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

      $this->l36_codigo =          ($this->l36_codigo == ""?@$GLOBALS["HTTP_POST_VARS"]["l36_codigo"]:$this->l36_codigo);
      $this->l36_julgforne =       ($this->l36_julgforne == ""?@$GLOBALS["HTTP_POST_VARS"]["l36_julgforne"]:$this->l36_julgforne);
      $this->l36_julgfornestatus = ($this->l36_julgfornestatus == ""?@$GLOBALS["HTTP_POST_VARS"]["l36_julgfornestatus"]:$this->l30_orcamitem);
      $this->l36_motivo =          ($this->l36_motivo == ""?@$GLOBALS["HTTP_POST_VARS"]["l36_motivo"]:$this->l36_motivo);
    
    } else {

      $this->l36_julgforne =  ($this->l36_julgforne == ""?@$GLOBALS["HTTP_POST_VARS"]["l36_julgforne"]:$this->l36_julgforne);
    
    }
  }

  public function excluir($l36_julgforne = null, $dbwhere = null)
  {
    $sql = " delete from julgfornehist where ";
    $sql2 = "";

    if (empty($dbwhere)) {

      if (!empty($l36_julgforne)) {

        if (!empty($sql2)) {
          $sql2 .= " and ";
        }

        $sql2 .= " l36_julgforne = $l36_julgforne ";
      }

    } else {

      $sql2 = $dbwhere;

    }

    $result = db_query($sql . $sql2);

    if ($result == false) {

      $this->erro_banco = str_replace("\n", "", @pg_last_error());
      $this->erro_sql   = "#56GF - Valores dos itens do orçamento nao Excluído. Exclusão Abortada.\\n";
      $this->erro_sql .= "Valores: " . $l36_julgforne;
      $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
      $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador1: \\n\\n " . $this->erro_banco . " \\n"));
      $this->erro_status = "0";
      $this->numrows_excluir = 0;
      return false;

    } else {

      if (pg_affected_rows($result) == 0) {

        $this->erro_banco = "";
        $this->erro_sql = "#66GF - Valores dos itens do orçamento nao Encontrado. Exclusão não Efetuada.\\n";
        $this->erro_sql .= "Valores: " . $l36_julgforne;
        $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
        $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador2: \\n\\n " . $this->erro_banco . " \\n"));
        $this->erro_status = "1";
        $this->numrows_excluir = 0;
        return true;

      } else {
        
        $this->erro_banco = "";
        $this->erro_sql = "Exclusão efetuada com Sucesso\\n";
        $this->erro_sql .= "Valores: " . $l36_julgforne;
        $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
        $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador: \\n\\n " . $this->erro_banco . " \\n"));
        $this->erro_status = "1";
        $this->numrows_excluir = pg_affected_rows($result);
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
      $this->erro_sql   = "Record Vazio na Tabela:julfornehist";
      $this->erro_msg   = "Usuário: \\n\\n ".$this->erro_sql." \\n\\n";
      $this->erro_msg   .=  str_replace('"',"",str_replace("'","",  "Administrador: \\n\\n ".$this->erro_banco." \\n"));
      $this->erro_status = "0";
      return false;
    }

    return $result;
  }

  // funcao do sql
  public function sql_query_file($l36_julgforne = null, $campos = "*", $ordem = null, $dbwhere = "")
  {
    $sql  = "select {$campos} ";
    $sql .= "  from julgfornehist ";

    $sql2 = "";

    if (empty($dbwhere)) {

      if (!empty($l36_julgforne)) {
        $sql2 .= " where julgfornehist.l36_julgforne = $l36_julgforne ";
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
