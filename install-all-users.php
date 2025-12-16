#!/usr/bin/php -q
<?php
require_once("libs/db_utils.php");
require_once("model/configuracao/TraceLog.model.php");
require_once("libs/db_stdlib.php");

ini_set('memory_limit', '-1');

$code = 0;

try {
    $path = __DIR__ . '/.env';
    $DB_SERVIDOR = "localhost";
    $DB_PORTA    = "5432";
    $DB_USUARIO  = "dbportal";
    $DB_SENHA    = "dbportal";
    $DB_BASE     = "e-cidade";

    if (file_exists($path)) {
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            if (strpos(trim($line), '#') === 0) {
                continue;
            }

            list($name, $value) = explode('=', $line, 2);
            $name = trim($name);
            $value = trim($value);

            // Remove as aspas do valor, se houver
            $value = trim($value, '"');
            $value = trim($value, "'");

            // Definir a variável de ambiente
            putenv(sprintf('%s=%s', $name, $value));
            $_ENV[$name] = $value;
            $_SERVER[$name] = $value;
        }

        $DB_SERVIDOR = $_ENV['DB_HOST'];
        $DB_PORTA    = $_ENV['DB_PORT'];
        $DB_USUARIO  = $_ENV['DB_USERNAME'];
        $DB_SENHA    = $_ENV['DB_PASSWORD'];

    }

    
    if ($argv[1]) {
        $DB_BASE     = "$argv[1]";
    }

   

    if (!($conn = @pg_connect("host=$DB_SERVIDOR dbname=$DB_BASE port=$DB_PORTA user=$DB_USUARIO password=$DB_SENHA"))) {
        echo "\n ERRO: Erro ao conectar com a base de dados \n";
        exit(1);
    }

    if($argv[2] == "limpar"){
        $outputDesktop = shell_exec("cp extension/data/extension/Desktop.data.dist extension/data/extension/Desktop.data");
        echo $outputDesktop;
        $outputDbportalV3 = shell_exec("cp extension/modification/data/modification/dbportal-v3-desktop.data.dist extension/modification/data/modification/dbportal-v3-desktop.data");
        echo $outputDbportalV3;    
    }
    
    $sqlsessao = "select login from db_usuarios where usuext=0;";
    $resultsessao = db_query($conn, $sqlsessao);
    for ($record_correto=0; $record_correto < pg_num_rows($resultsessao); $record_correto++) {
        $login = db_utils::fieldsMemory($resultsessao, $record_correto)->login;
        $output = shell_exec("bin/v3/extension/install Desktop ".$login);
        echo $output;
    }

} catch (Exception $error) {

  echo "\n message: ". $error;
  $code = 2;
}

echo "\n memory: " . round((memory_get_peak_usage(true)/1024)/1024, 2) . "mb\n\n";

exit($code);
