<?
//MODULO: Licitação fase de lances
//CLASSE DA ENTIDADE julgforne
class cl_julgforne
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
  var $l34_codigo          = NULL;
  var $l34_julgfornestatus = NULL;
  var $l34_orcamforne      = NULL;
  var $l34_orcamitem       = NULL;
  var $l34_numerolote      = NULL;

  // cria propriedade com as variaveis do arquivo
  var $campos = "
    l34_codigo = bigserial = Código do fornecedor em julgamento
    l34_julgfornestatus = int4 = Código stattus do fornecedor no item em julgamento
    l34_orcamforne = int4 = Código do fornecedor
    l34_orcamitem = int4 = Código do item
    l34_numerolote = int4 = Código do lote";

  public function cl_julgforne()
  {
    $this->rotulo = new rotulo("julgforne");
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

      $this->l34_codigo =          ($this->l34_codigo == ""?@$GLOBALS["HTTP_POST_VARS"]["l34_codigo"]:$this->l34_codigo);
      $this->l34_julgfornestatus = ($this->l34_julgfornestatus == ""?@$GLOBALS["HTTP_POST_VARS"]["l34_julgfornestatus"]:$this->l34_julgfornestatus);
      $this->l34_orcamforne =      ($this->l34_orcamforne == ""?@$GLOBALS["HTTP_POST_VARS"]["l34_orcamforne"]:$this->l30_orcamitem);
      $this->l34_orcamitem =       ($this->l34_orcamitem == ""?@$GLOBALS["HTTP_POST_VARS"]["l34_orcamitem"]:$this->l34_orcamitem);
      $this->l34_numerolote =      ($this->l34_numerolote == ""?@$GLOBALS["HTTP_POST_VARS"]["l34_numerolote"]:$this->l34_numerolote);
    
    } else {

      $this->l34_orcamforne =  ($this->l34_orcamforne == ""?@$GLOBALS["HTTP_POST_VARS"]["l34_orcamforne"]:$this->l34_orcamforne);
    
    }
  }

  public function excluir($l34_orcamforne = null, $dbwhere = null)
  {
    $sql = " delete from julgforne where ";
    $sql2 = "";

    if (empty($dbwhere)) {

      if (!empty($l34_orcamforne)) {

        if (!empty($sql2)) {
          $sql2 .= " and ";
        }

        $sql2 .= " l34_orcamforne = $l34_orcamforne ";
      }

    } else {

      $sql2 = $dbwhere;

    }

    $result = db_query($sql . $sql2);

    if ($result == false) {

      $this->erro_banco = str_replace("\n", "", @pg_last_error());
      $this->erro_sql   = "#56GF - Valores dos itens do orçamento nao Excluído. Exclusão Abortada.\\n";
      $this->erro_sql .= "Valores: " . $l34_orcamforne;
      $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
      $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador1: \\n\\n " . $this->erro_banco . " \\n"));
      $this->erro_status = "0";
      $this->numrows_excluir = 0;
      return false;

    } else {

      if (pg_affected_rows($result) == 0) {

        $this->erro_banco = "";
        $this->erro_sql = "#66GF - Valores dos itens do orçamento nao Encontrado. Exclusão não Efetuada.\\n";
        $this->erro_sql .= "Valores: " . $l34_orcamforne;
        $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
        $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador2: \\n\\n " . $this->erro_banco . " \\n"));
        $this->erro_status = "1";
        $this->numrows_excluir = 0;
        return true;

      } else {
        
        $this->erro_banco = "";
        $this->erro_sql = "Exclusão efetuada com Sucesso\\n";
        $this->erro_sql .= "Valores: " . $l34_orcamforne;
        $this->erro_msg   = "Usuário: \\n\\n " . $this->erro_sql . " \\n\\n";
        $this->erro_msg   .=  str_replace('"', "", str_replace("'", "",  "Administrador: \\n\\n " . $this->erro_banco . " \\n"));
        $this->erro_status = "1";
        $this->numrows_excluir = pg_affected_rows($result);

        $resmanut = db_query("select nextval('db_manut_log_manut_sequencial_seq') as seq");
        $seq   = pg_result($resmanut, 0, 0);

        $result = db_query("
          insert into db_manut_log values(
            $seq,
            'l34_codigo: " . $this->l34_codigo . 
              " l34_julgfornestatus: " . $this->l34_julgfornestatus . 
              " l34_orcamforne:" . $this->l34_orcamforne . 
              " l34_orcamitem:" . $this->l34_orcamitem . 
              " l34_numerolote:" . $this->l34_numerolote . 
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
      $this->erro_sql   = "Record Vazio na Tabela:julforne";
      $this->erro_msg   = "Usuário: \\n\\n ".$this->erro_sql." \\n\\n";
      $this->erro_msg   .=  str_replace('"',"",str_replace("'","",  "Administrador: \\n\\n ".$this->erro_banco." \\n"));
      $this->erro_status = "0";
      return false;
    }

    return $result;
  }

  // funcao do sql
  public function sql_query_file($l34_orcamforne = null, $campos = "*", $ordem = null, $dbwhere = "")
  {
    $sql  = "select {$campos} from julgforne ";
    $sql2 = "";

    if (empty($dbwhere)) {

      if (!empty($l34_orcamforne)) {
        $sql2 .= " where julgforne.l34_orcamforne = $l34_orcamforne ";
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
