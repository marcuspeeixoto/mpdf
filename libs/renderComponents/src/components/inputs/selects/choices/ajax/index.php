<?php
    // Gera um identificador único (UUID) hexadecimal de 32 caracteres.
    // Esse UUID será utilizado para garantir que o id seja único e válido para o HTML

use App\Support\String\StringHelper;

    $uuid = bin2hex(random_bytes(16));

    // Verifica se um ID foi fornecido, caso contrário, atribui um ID padrão ('simple-ajax-choice')
    $id = isset($variaveisComponents['id']) 
        ? $variaveisComponents['id'] 
        : 'simple-ajax-choice';

    // Sanitiza o ID para garantir que ele contenha apenas caracteres alfanuméricos em minúsculas, removendo outros caracteres.
    $idSanitize = preg_replace('/[^A-Za-zA-Z0-9]/', '', $id);

    // Atribui a classe CSS personalizada ou usa a classe padrão 'select' para o componente
    $class = isset($variaveisComponents['class']) 
        ? $variaveisComponents['class'] 
        : 'select';

    // Atribui o nome do campo (usado para envio do formulário) ou usa 'state' como valor padrão
    $name = isset($variaveisComponents['name']) 
        ? $variaveisComponents['name'] 
        : 'state';

    // Atribui o texto da label ou um valor padrão
    $label = isset($variaveisComponents['label']) 
        ? $variaveisComponents['label'] 
        : 'Selecione uma opÃ§Ã£o';

    // Atribui as opções para o campo select (array de pares valor-texto), ou usa um array vazio caso não seja fornecido
    $options = isset($variaveisComponents['options']) 
        ? $variaveisComponents['options'] 
        : [];

    // Define a opção selecionada inicialmente ou um valor vazio caso não haja seleção prévia
    $selected = isset($variaveisComponents['selected']) 
        ? $variaveisComponents['selected'] 
        : '';

    // Define se o campo é obrigatório ou não (não obrigatório por padrão)
    $required = isset($variaveisComponents['required']) 
        ? $variaveisComponents['required'] 
        : false;

    // Atribui o tamanho do campo de seleção com base em uma configuração fornecida, ou usa 'simple-ajax-choice-md' como valor padrão
    $size = isset($variaveisComponents['size']) 
        ? 'simple-ajax-choice-'.$variaveisComponents['size'] 
        : 'simple-ajax-choice-md';

    // Verifica se existe um índice inicial para as opções (caso haja necessidade de customização dos índices das opções)
    $startIndex = $variaveisComponents['startIndex'] ?? null;

    // Prepara atributos personalizados, como 'data-*' ou outros atributos HTML adicionais
    if (isset($startIndex) && $startIndex && array_is_list($options)) {
        $realOptions = [];
        $index = $startIndex;

        foreach ($options as $text) {
            $realOptions[$text] = $text;
            $index++;
        }

        $options = $realOptions;
    }

    $customAttributes = '';
    if (isset($variaveisComponents['attributes']) && is_array($variaveisComponents['attributes'])) {
        foreach ($variaveisComponents['attributes'] as $key => $value) {
            // Escapa as chaves e valores dos atributos para evitar vulnerabilidades (exemplo: XSS)
            $customAttributes .= htmlspecialchars($key) . '="' . htmlspecialchars($value) . '" ';
        }
    }

    $routeAjax = !empty($variaveisComponents['routeAjax']) ? $variaveisComponents['routeAjax'] : '';

    $placeholder = !empty($variaveisComponents['placeholder']) ? $variaveisComponents['placeholder'] : null;

    $onChangeFunction = !empty($variaveisComponents['onChangeFunction']) ? $variaveisComponents['onChangeFunction'] : null;

    // Inclui o arquivos CSS
    includeOnceAsset('css', '/libs/renderComponents/src/components/inputs/selects/choices/base.min.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/inputs/selects/choices/choices-sizes.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/inputs/selects/choices/choices.min.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/inputs/selects/choices/ajax/ajax.css');
    
    // Inclui o arquivos JavaScript
    includeOnceAsset('js', '/libs/renderComponents/src/components/inputs/selects/choices/choices.min.js');
    includeOnceAsset('js', '/libs/renderComponents/src/components/inputs/selects/choices/ajax/ajax.js');
?>

<div class="simple-ajax-choice <?= $size ?>">
    <div class="choice-content">
        <label for="<?=$idSanitize?>" class="label">
            <b><?= $label ?></b>
            <?php if ($required): ?>
                <i class="icon asterisk"></i>
            <?php endif; ?>
        </label>

        <select
            id="<?=$idSanitize?>"
            class="select"
            name="<?= $name ?> 
            <?php ($required) ?: "required"; ?>"
            <?= $customAttributes ?>
        >
            <option value=""><?= StringHelper::convertToUtf8($placeholder ?? 'Selecione uma opção') ?></option>
            <?php foreach ($options as $key => $text): ?>
                <option value="<?= $key ?>" <?= $key == $selected ? 'selected' : '' ?>>
                    <?= $text ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<script>
    if (!window.choicesTranslations) {
        window.choicesTranslations = {
            loadingText: 'Carregando...',
            noResultsText: 'Nenhum resultado encontrado',
            noChoicesText: '<?= StringHelper::convertToUtf8('Nenhuma opção disponível'); ?>',
            itemSelectText: 'Pressione para selecionar',
            uniqueItemText: 'Apenas valores únicos podem ser adicionados',
            customAddItemText: '<?= StringHelper::convertToUtf8('Apenas valores que atendem a condições específicas podem ser adicionados'); ?>',
            addItemText: (value) => `Pressione Enter para adicionar <b>"${value}"</b>`,
            maxItemText: (maxItemCount) => `Somente ${maxItemCount} valores podem ser adicionados`,
            searchEnabled: true,
            itemSelectText: '',
            shouldSort: false
        };
    }
    
    window.addEventListener('load', function() {
        const maxDuration = 10000;
        const checkInterval = 100;
        let elapsedTime = 0;

        function initializeChoices<?=$uuid?>() {
            if (typeof Choices !== 'undefined') {
                const selectElement = document.getElementById("<?=$idSanitize?>");
                const choices = new Choices(selectElement, {
                    ...window.choicesTranslations,
                    searchEnabled: true,
                    itemSelectText: '',
                    shouldSort: false,
                    position: 'bottom',
                    resetScrollPosition: false,
                });

                selectElement.choicesInstance = choices;

                initializeChoiceAjax_<?=$idSanitize?>()

                selectElement.addEventListener('change', function(event) {
                    onSelectChange_<?=$idSanitize?>(event.target.value);
                });
            } else if (elapsedTime < maxDuration) {
                elapsedTime += checkInterval;
                setTimeout(initializeChoices<?=$uuid?>, checkInterval);
            } else {
                console.error('Choices.js não foi carregado após 10 segundos.');
            }
        }

        initializeChoices<?=$uuid?>();
    });

    function resetSelectToDefault_<?=$idSanitize?>() {
        const selectElement = document.getElementById("<?=$idSanitize?>");

        if (!selectElement) return;

        const instance = selectElement.choicesInstance;

        // Se o Choices.js estiver aplicado, resetar via API
        if (instance) {
            instance.clearChoices();
            instance.setChoices(
                [
                    {
                        value: '',
                        label: '<?= StringHelper::convertToUtf8($placeholder ?? 'Selecione uma opção') ?>',
                        disabled: true
                    }
                ]
            )
            instance.removeActiveItems(); // Remove a seleção atual
            instance.setChoiceByValue(''); // Define o valor vazio (opcional, útil para mostrar a opção padrão "Selecione uma opção")
        } else {
            selectElement.value = '';
        }
    }

    function setSelectValue_<?=$idSanitize?>(id, text) {
        const selectElement = document.getElementById("<?=$idSanitize?>");

        if (!selectElement) return;

        if (selectElement.choicesInstance) {
            const instance = selectElement.choicesInstance;

            resetSelectToDefault_<?=$idSanitize?>()

            instance.setChoices(
                [
                    {
                        value: id,
                        label: text,
                        selected: true,
                        disabled: false
                    }
                ],
                'value',
                'label',
                false
            );
        } else {
            selectElement.value = value;
        }
    }

    function getSelectValues_<?=$idSanitize?>() {
        const selectElement = document.getElementById("<?=$idSanitize?>");

        if (!selectElement) return null;

        if (selectElement.choicesInstance) {
            const selected = selectElement.choicesInstance.getValue(true);
            return selected || null;
        }

        return selectElement.value || null;
    }

    function initializeChoiceAjax_<?=$idSanitize?>(){
        const selectElement = document.getElementById("<?=$idSanitize?>");
        const ajaxUrl = '<?= $routeAjax ?>';

        if (!ajaxUrl || !selectElement.choicesInstance) return;

        const choices = selectElement.choicesInstance;

        choices.config.searchChoices = false;

        selectElement.addEventListener("search", function (event) {
            const searchTerm = event.detail.value;

            if (searchTerm.length < 2) return;

            fetch(`${ajaxUrl}?q=${encodeURIComponent(searchTerm)}`)
                .then(response => response.json())
                .then(data => {
                    if (!Array.isArray(data.data)) return;

                    choices.clearChoices();

                    choices.setChoices(
                        data.data.map(item => ({
                            value: item.id,
                            label: item.name,
                            selected: false,
                            disabled: false
                        })),
                        'value',
                        'label',
                        false
                    );
                })
                .catch(error => {
                    console.error("Erro ao buscar dados via AJAX:", error);
                });
        });
    }

    function onSelectChange_<?=$idSanitize?>(value) {
        <?php if(!empty($onChangeFunction)): ?>
            <?= $onChangeFunction ?>(value)
        <?php endif; ?>
    }

    function toggleSelectDisabled_<?=$idSanitize?>(shouldDisable = true) {
        const selectElement = document.getElementById("<?=$idSanitize?>");

        if (!selectElement) {
            console.warn(`Elemento com id "${id}" não encontrado.`);
            return;
        }

        selectElement.disabled = shouldDisable;

        if (selectElement.choicesInstance) {
            const instance = selectElement.choicesInstance;

            if (shouldDisable) {
                instance.disable();
            } else {
                instance.enable();
            }
        }
    }

</script>

<?php
    // Limpar variáveis após uso
    unset($id, $class, $name, $label, $options, $selected, $required, $startIndex, $options, $customAttributes);
?>