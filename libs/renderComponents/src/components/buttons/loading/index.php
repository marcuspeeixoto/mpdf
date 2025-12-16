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

    includeOnceAsset('css', '/libs/renderComponents/src/components/buttons/loading/loading.css');
?>
<div class="bottom-loader <?= $class ?>" id="<?=$idSanitize?>" style="display: <?= $show ?>;">
    <div class="spinner"></div>
</div>