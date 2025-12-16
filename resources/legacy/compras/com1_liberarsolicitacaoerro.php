<?php
    use App\Support\String\StringHelper;

    require_once("libs/renderComponents/index.php");
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <title>E-Cidade Contass - <?= StringHelper::convertToUtf8('Liberar Solicitação') ?></title>
    <meta charset="ISO-8859-1">
    <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-1">
    <meta http-equiv="Expires" CONTENT="0">
    <link rel="stylesheet" href="<?= url()->to('/') ?>/public/assets/css/lic_fasedelance.css">
</head>

<style>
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
                    <?= $message; ?>
                </p>
            </div>
        </div>
    </div>

    <?php $component->render('toast/default') ?>

    <script>

    </script>
</body>

</html>