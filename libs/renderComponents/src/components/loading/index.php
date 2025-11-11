<?php
    // Verifica se um ID foi fornecido, caso contrário, atribui um ID padrão ('simple-choice')
    $id = isset($variaveisComponents['id']) 
        ? $variaveisComponents['id'] 
        : 'simple-choice';

    // Sanitiza o ID para garantir que ele contenha apenas caracteres alfanuméricos em minúsculas, removendo outros caracteres.
    $idSanitize = preg_replace('/[^A-Za-zA-Z0-9]/', '', $id);

    // Atribui a classe CSS personalizada ou usa a classe padrão 'select' para o componente
    $class = isset($variaveisComponents['class']) 
        ? $variaveisComponents['class'] 
        : '';
    
    $show = !empty($variaveisComponents['show']) ? 'flex' : 'none';

    includeOnceAsset('css', '/libs/renderComponents/src/components/loading/loading.css');
?>

<div id="<?= $idSanitize ?>" class="loader-hidden full-screen-loader <?= $class ?>" role="status" aria-live="polite" aria-hidden="true" style="display: <?= $show ?>;">
    <div class="loader-backdrop"></div>
    <div class="loader-inner" aria-label="Carregando">
        <div class="spinner" aria-hidden="true"></div>
        <div class="loader-text">Carregando...</div>
    </div>
</div>