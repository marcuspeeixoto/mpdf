<?php
    use App\Support\String\StringHelper;
    require_once("libs/renderComponents/index.php");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <title>E-Cidade Contass - <?= StringHelper::convertToUtf8('Perfis de Aprovação (Solicitação de Compras)') ?></title>
    <meta charset="ISO-8859-1">
    <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <link rel="stylesheet" href="<?= url()->to('/') ?>/public/assets/css/lic_fasedelance.css">
</head>
<style>
    .icon.pencil-square,
    .icon.trash{
        width: 17px !important;
        height: 17px !important;
    }

    .message-permission{
        border: 2px solid #ccc;
        margin: 10px;
        padding: 10px;
        text-align: center;
    }
</style>
<body>
    <?php $component->render('toast/default') ?>
    <?php $component->render('icons') ?>

    <div class="container">
        <div class="row">
            <div class="col xs-12 sm-12 md-12 lg-12 xl-12">
                <p class="message-permission">
                    <?= StringHelper::convertToUtf8('Usuário: O seu usuário não possui permissões para utilizar esta rotina ou não está vinculado à uma comissão/perfil de avaliação de solicitação de compras. Gentileza solicitar ao responsável pela comissão ou entrar em contato com o suporte.'); ?>
                </p>
            </div>
        </div>
    </div>

    <script>

    </script>
</body>
</html>