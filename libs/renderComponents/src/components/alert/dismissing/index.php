<?php
// Atribui valores a variáveis ou usa valores padrão
$id = isset($variaveisComponents['id']) ? $variaveisComponents['id'] : '';

// Define a classe CSS com base nos valores de $variaveisComponents
$design = isset($variaveisComponents['design'])
    ? $variaveisComponents['design'] . '-D41D8'
    : '';

// Atribui uma mensagem ou deixa em branco caso não exista a chave 'message'
$message = isset($variaveisComponents['message'])
    ? $variaveisComponents['message']
    : '';

// Inclui o arquivos CSS
includeOnceAsset('css', '/libs/renderComponents/src/components/alert/dismissing/dismissing.css');
// Inclui o arquivos JavaScript
includeOnceAsset('js', '/libs/renderComponents/src/components/alert/dismissing/dismissing.js');
?>

<div id="<?= $id ?>" class="alert-D41D8 <?= $design ?>>" role="alert">
    <div class="message">
        <?= $message ?>
    </div>

    <button class="close-btn" aria-label="Fechar alerta" onclick="closeAlert('<?= $id ?>')">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14" width="12" height="12">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1l6 6m0 0l6 6M7 7l6-6M7 7l-6 6" />
        </svg>
    </button>
</div>

<script>
    function closeAlert(id) {
        const alert = document.getElementById(id);
        if (alert) {
            alert.style.display = 'none';
        }
    }
</script>


<?php
// Limpar variáveis após uso
unset($id, $class, $message);
?>