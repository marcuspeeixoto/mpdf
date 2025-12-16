<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php require_once 'libs/renderComponents/doc.php'; ?>

    <style>
        hr {
            margin: 1rem 0;
            border: none;
            border-top: 1px solid #ccc;
            margin-top: 10px;
            margin-bottom: 10px;
        }
    </style>

    <?php $component->render('alert/dismissing', [
        'id' => 'alert-D41D8',
        'message' => 'Este é um alerta que pode ser fechado.',
        'design' => 'primary'
    ]); ?>

    <hr>

    <?php $component->render('alert/dismissing', [
        'id' => 'alert-D41D8',
        'message' => 'Este é um alerta que pode ser fechado.',
        'design' => 'success'
    ]); ?>

    <hr>

    <?php $component->render('alert/dismissing', [
        'id' => 'alert-D41D8',
        'message' => 'Este é um alerta que pode ser fechado.',
        'design' => 'info'
    ]); ?>

    <hr>

    <?php $component->render('alert/dismissing', [
        'id' => 'alert-D41D8',
        'message' => 'Este é um alerta que pode ser fechado.',
        'design' => 'warning'
    ]); ?>

    <hr>

    <?php $component->render('alert/dismissing', [
        'id' => 'alert-D41D8',
        'message' => 'Este é um alerta que pode ser fechado.',
        'design' => 'danger'
    ]); ?>
</body>

</html>