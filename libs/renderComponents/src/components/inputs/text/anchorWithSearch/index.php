<?php
    // Gera um identificador único (UUID) hexadecimal de 32 caracteres.
    // Esse UUID será utilizado para garantir que o id seja único e válido para o HTML
    $uuid = bin2hex(random_bytes(16));
    
    // Atribui um ID ao componente. Se o ID não for fornecido, um valor padrão é utilizado.
    $id = isset($variaveisComponents['id']) 
        ? $variaveisComponents['id'] 
        : 'default-textfield-anchor';
    
    // Atribui um valor para o placeholder. Se não for fornecido, o valor será uma string vazia.
    $placeholder = isset($variaveisComponents['placeholder']) 
        ? $variaveisComponents['placeholder'] 
        : '';
    
    // Atribui uma classe CSS personalizada para o input. Se não for fornecida, a classe padrão 'textfield-anchor-input' é usada.
    $inputClass = isset($variaveisComponents['inputClass']) 
        ? $variaveisComponents['inputClass'] 
        : 'textfield-anchor-input';
    
    // Atribui um valor para o label do campo. Caso não seja fornecido, o valor será uma string vazia.
    $label = isset($variaveisComponents['label']) 
        ? $variaveisComponents['label'] 
        : '';
    
    // Atribui o nome do campo de entrada, que será usado no envio do formulário. Caso não seja fornecido, o valor será uma string vazia.
    $name = isset($variaveisComponents['name']) 
        ? $variaveisComponents['name'] 
        : '';
    
    // Atribui o valor inicial do campo de entrada. Se não for fornecido, o valor será uma string vazia.
    $value = isset($variaveisComponents['value']) 
        ? $variaveisComponents['value'] 
        : '';
    
    // Verifica se o campo é obrigatório. Se for, o atributo 'required' será adicionado ao campo.
    $required = isset($variaveisComponents['required']) && $variaveisComponents['required'] 
        ? 'required' 
        : false;
    
    // Atribui o tamanho do campo de entrada, conforme especificado nas variáveis de componentes. Se não for fornecido, um tamanho médio é utilizado.
    $size = isset($variaveisComponents['size']) 
        ? 'textfield-anchor-with-search-container-'.$variaveisComponents['size'] 
        : 'textfield-anchor-with-search-container-md';
    
    // Verifica se o campo está desabilitado. Se for, o atributo 'disabled' será adicionado ao campo.
    $disabled = (isset($variaveisComponents['disabled']) && $variaveisComponents['disabled']) 
        ? 'disabled' 
        : '';

    // Atribui o ID do modal (se fornecido). Caso contrário, o valor será uma string vazia.
    $idModal = (isset($variaveisComponents['idModal'])) 
        ? $variaveisComponents['idModal'] 
        : '';
    
    // Atribui o ID da grid (se fornecido), realizando a sanitização para garantir que ele contenha apenas caracteres alfanuméricos.
    $idGrid = (isset($variaveisComponents['idGrid'])) 
        ? preg_replace('/[^A-za-z0-9]/', '', $variaveisComponents['idGrid']) 
        : '';

    // Constrói atributos personalizados (como data-* ou outras customizações)
    $customAttributes = '';
    if (isset($variaveisComponents['attributes']) && is_array($variaveisComponents['attributes'])) {
        foreach ($variaveisComponents['attributes'] as $key => $value) {
            // Adiciona cada atributo personalizado (escapando as chaves e valores) para a string customAttributes
            $customAttributes .= htmlspecialchars($key) . '="' . htmlspecialchars($value) . '" ';
        }
    }
    
    $inputChangeFunction = !empty($variaveisComponents['inputChangeFunction'])? $variaveisComponents['inputChangeFunction'] : false;

    $delay = !empty($variaveisComponents['delay'])? (int)$variaveisComponents['delay'] : 300;

    // Inclui o arquivos CSS
    includeOnceAsset('css', '/libs/renderComponents/src/components/inputs/text/anchorWithSearch/simple.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/modais/simpleModal/simpleModal.css');
    
    // Inclui o arquivos JavaScript
    includeOnceAsset('js', '/libs/renderComponents/src/components/inputs/text/anchorWithSearch/simple.js');
    includeOnceAsset('js', '/libs/renderComponents/src/components/modais/simpleModal/simpleModal.js');
    includeOnceAsset('js', '/libs/renderComponents/src/components/modais/modais.js');
?>

<div class="textfield-anchor-with-search-container">
    <label for="<?= $id ?>" class="label">
        <a onclick="eventAnchorWithSearch<?=$uuid?>();">
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" width="10" height="10" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                </svg>
                <b><?= $label ?></b>
            </span>
            
            <span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="display: inline-block; width: 20px; height: 20px; background-size: contain; background-repeat: no-repeat; background-position: center; vertical-align: middle; margin-right: 5px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
                <?php if ($required): ?>
                    <i class="icon asterisk"></i>
                <?php endif; ?>
            </span>
        </a>
    </label>

    <div style="position: relative; display: inline-block; cursor: crosshair; width: 100%;">
        <input
            style="position: relative; z-index: 1;"
            id="<?=$id?>"
            type="text"
            name="<?= $name ?>"
            value="<?= $value ?>"
            class="<?= $inputClass ?> <?= $size ?>"
            placeholder="<?= $placeholder ?>"
            <?= $disabled ?>
            <?= $required ?>
            <?= $customAttributes ?>
            <?= !empty($inputChangeFunction)? 'oninput="eventAnchorOnInput'.$uuid.'()"' : ''; ?>       
        >
    </div>
</div>

<script>
    let delay<?=$uuid?> = <?= $delay ?>;
    let timerAnchorInput<?= $uuid ?>;

    function eventAnchorWithSearch<?=$uuid?>() {
        openModal('<?=$idModal?>');
        refreshGrid<?=$idGrid?>('{}');
    }

    function eventAnchorOnInput<?= $uuid ?>(){
        document.getElementById('<?=$id?>').value = document.getElementById('<?=$id?>').value.replace(/\D/g, '')
        <?php if(!empty($inputChangeFunction)): ?>
            clearTimeout(timerAnchorInput<?= $uuid ?>);

            timerAnchorInput<?= $uuid ?> = setTimeout(() => {
                <?= $inputChangeFunction ?>(document.getElementById('<?=$id?>').value)
            }, delay<?=$uuid?>);
        <?php endif; ?>
    }
</script>

<?php
    // Limpar variáveis após uso
    unset($uuid, $id, $placeholder, $containerClass, $inputClass, $label, $name, $value, $required, $size, $disabled, $idModal, $idGrid, $customAttributes);
?>