<?php
    use App\Support\String\StringHelper;

    $uuid = bin2hex(random_bytes(16));

    $id = isset($variaveisComponents['id'])
        ? htmlspecialchars($variaveisComponents['id'])
        : 'customAccordion';

    $idSanitize = preg_replace('/[^A-Za-zA-Z0-9]/', '', $id);

    $class = isset($variaveisComponents['class'])
        ? htmlspecialchars($variaveisComponents['class'])
        : 'simple-accordion';

    includeOnceAsset('css', '/libs/renderComponents/src/components/accordion/simple/simple.css');

    // Inclui o arquivos JavaScript
    includeOnceAsset('js', '/libs/renderComponents/src/components/accordion/simple/simple.js');
?>

<div id="<?= $idSanitize ?>" class="accordion <?= $class ?>">
    <div class="accordion-item">

<?php
    unset($uuid, $id, $class, $idSanitize);
?>