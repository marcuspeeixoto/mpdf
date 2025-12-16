<?php
    // Gera um identificador único (UUID) hexadecimal de 32 caracteres.
    // Esse UUID será utilizado para garantir que o id seja único e válido para o HTML

use App\Support\String\StringHelper;

    $uuid = bin2hex(random_bytes(16));

    // Verifica se um ID foi fornecido, caso contrário, atribui um ID padrão ('simple-choice')
    $id = isset($variaveisComponents['id']) 
        ? $variaveisComponents['id'] 
        : 'simple-choice';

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
        : mb_convert_encoding('Selecione uma opção', "UTF-8", "ISO-8859-1");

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

    // Atribui o tamanho do campo de seleção com base em uma configuração fornecida, ou usa 'simple-choice-md' como valor padrão
    $size = isset($variaveisComponents['size']) 
        ? 'simple-choice-'.$variaveisComponents['size'] 
        : 'simple-choice-md';

    // Verifica se existe um índice inicial para as opções (caso haja necessidade de customização dos índices das opções)
    $startIndex = $variaveisComponents['startIndex'] ?? null;

    $onChange = $variaveisComponents['change'] ?? null;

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

    // Inclui o arquivos CSS
    includeOnceAsset('css', '/libs/renderComponents/src/components/inputs/selects/choices/base.min.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/inputs/selects/choices/choices-sizes.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/inputs/selects/choices/choices.min.css');
    includeOnceAsset('css', '/libs/renderComponents/src/components/inputs/selects/choices/simple/simple.css');
    
    // Inclui o arquivos JavaScript
    includeOnceAsset('js', '/libs/renderComponents/src/components/inputs/selects/choices/choices.min.js');
    includeOnceAsset('js', '/libs/renderComponents/src/components/inputs/selects/choices/simple/simple.js');
?>

<div class="simple-choice <?= $size ?>">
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
            <option value=""><?= StringHelper::convertToUtf8('Selecione uma opção') ?></option>
            <?php foreach ($options as $key => $text): ?>
                <option value="<?= $key ?>">
                    <?= $text ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<script>
    if (!window.choicesTranslations) {
        window.choicesTranslations = {
            loadingText: '<?= mb_convert_encoding('Carregando...', "UTF-8", "ISO-8859-1") ?>',
            noResultsText: '<?= mb_convert_encoding('Nenhum resultado encontrado', "UTF-8", "ISO-8859-1") ?>',
            noChoicesText: '<?= mb_convert_encoding('Nenhuma opção disponível', "UTF-8", "ISO-8859-1") ?>',
            itemSelectText: '<?= mb_convert_encoding('Pressione para selecionar', "UTF-8", "ISO-8859-1") ?>',
            uniqueItemText: '<?= mb_convert_encoding('Apenas valores únicos podem ser adicionados', "UTF-8", "ISO-8859-1") ?>',
            customAddItemText: '<?= mb_convert_encoding('Apenas valores que atendem a condições específicas podem ser adicionados', "UTF-8", "ISO-8859-1") ?>',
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

                <?php if (!empty($selected)): ?>
                    choices.setChoiceByValue('<?= $selected ?>');
                <?php endif; ?>

            } else if (elapsedTime < maxDuration) {
                elapsedTime += checkInterval;
                setTimeout(initializeChoices<?=$uuid?>, checkInterval);
            } else {
                console.error('Choices.js não foi carregado após 10 segundos.');
            }
        }

        initializeChoices<?=$uuid?>();
    });

    window.addEventListener(
        "keydown",
        (e) => {
            const target = e.target;
            const key = e.key;

            if (!target.classList.contains("choices")) {
                return;
            }

            if (
                key === "Tab" ||
                key === "ArrowUp" ||
                key === "ArrowDown" ||
                key === "ArrowLeft" ||
                key === "ArrowRight"
            ) {
                e.stopPropagation();
                e.preventDefault(); 

                const selectContainer = target.closest(".choices");
                if (selectContainer) {
                    target.click();
                }
                return;
            }
        },
        true
    );

    function resetSelectToDefault_<?=$idSanitize?>() {
        const selectElement = document.getElementById("<?=$idSanitize?>");

        if (!selectElement) return;

        // Se o Choices.js estiver aplicado, resetar via API
        if (selectElement.choicesInstance) {
            selectElement.choicesInstance.removeActiveItems(); // Remove a seleção atual
            selectElement.choicesInstance.setChoiceByValue(''); // Define o valor vazio (opcional, útil para mostrar a opção padrão "Selecione uma opção")
        } else {
            // Fallback se Choices.js não estiver aplicado
            selectElement.value = '';
        }
    }

    function setSelectValue_<?=$idSanitize?>(value) {
        const selectElement = document.getElementById("<?=$idSanitize?>");

        if (!selectElement) return;

        if (selectElement.choicesInstance) {
            const instance = selectElement.choicesInstance;

            instance.removeActiveItems();

            const found = instance._currentState.choices.find(choice => choice.value == value);

            if (found) {
                instance.setChoiceByValue(value);
            } else {
                console.warn(`Valor "${value}" não encontrado nas opções.`);
            }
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

    function toggleSelectDisabled_<?=$idSanitize?>(shouldDisable = true) {
        const selectElement = document.getElementById("<?=$idSanitize?>");

        if (!selectElement) {
            console.warn(`Elemento com id "<?=$idSanitize?>" não encontrado.`);
            return;
        }

        const instance = selectElement.choicesInstance;
        if (!instance) {
            console.warn("Choices instance não encontrada neste select.");
            return;
        }

        if (shouldDisable) {
            instance.disable();   // desabilita apenas o componente
        } else {
            instance.enable();    // reabilita sem mexer nas opções
        }
    }
    
    function clearSelectOptions_<?=$idSanitize?>() {
        const selectElement = document.getElementById("<?=$idSanitize?>");

        if (!selectElement) return;

        selectElement.innerHTML = '';

        if (selectElement.choicesInstance) {
            selectElement.choicesInstance.destroy();
            delete selectElement.choicesInstance;
        }
    }

    function setNewSelectOptions_<?=$idSanitize?>(options = []) {
        const selectElement = document.getElementById("<?=$idSanitize?>");

        if (!selectElement) return;

        clearSelectOptions_<?=$idSanitize?>();

        for (const opt of options) {
            const option = document.createElement('option');
            option.value = opt.value;
            option.textContent = opt.label;
            selectElement.appendChild(option);
        }

        selectElement.choicesInstance = new Choices(selectElement, {
            ...window.choicesTranslations,
            searchEnabled: true,
            itemSelectText: '',
            shouldSort: false,
            position: 'bottom',
            resetScrollPosition: false,
        });
    }

    <?php if(!empty($onChange)): ?>
        document.getElementById("<?=$idSanitize?>").addEventListener('change', function() {
            <?= $onChange; ?>(getSelectValues_<?=$idSanitize?>());
        });
    <?php endif; ?>
</script>

<?php
    // Limpar variáveis após uso
    unset($id, $class, $name, $label, $options, $selected, $required, $startIndex, $options, $customAttributes);
?>