<?php
    use App\Support\String\StringHelper;

    $uuid = bin2hex(random_bytes(16));

    $id = isset($variaveisComponents['id'])
        ? htmlspecialchars($variaveisComponents['id'])
        : 'customAccordion';

    $idSanitize = preg_replace('/[^A-Za-zA-Z0-9]/', '', $id);

    $onClose = $variaveisComponents['onClose'] ?? null;

    $onOpen = $variaveisComponents['onOpen'] ?? null;

    $isSingle = !empty($variaveisComponents['isSingle']);
    
?>
    </div>
</div>
<script>
    const accordion_<?= $idSanitize ?> = new Accordion('#<?= $idSanitize ?>', { singleOpen: <?= $isSingle? 'true' : 'false' ?> });

    function refresh_<?= $idSanitize ?>(){
        accordion_<?= $idSanitize ?>.refresh();
    }
    
    function addItem_<?= $idSanitize ?>(html){
        accordion_<?= $idSanitize ?>.addItem(html)
    }

    function clear_<?= $idSanitize ?>(){
        accordion_<?= $idSanitize ?>.clearAll();
    }

    <?php if(!empty($onOpen)): ?>
        accordion_<?= $idSanitize ?>.setOpenCallback((item) => {
            <?= $onOpen ?>(item);
        });
    <?php endif; ?>

    <?php if(!empty($onClose)): ?>
        accordion_<?= $idSanitize ?>.setCloseCallback((item) => {
            <?= $onClose ?>(item);
        });
    <?php endif; ?>

</script>