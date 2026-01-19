<?php

    use App\Support\String\StringHelper;

    // Gera um identificador único (UUID) hexadecimal de 32 caracteres.
    $uuid = bin2hex(random_bytes(16));

    // Define o ID do componente, utilizando um valor padrão caso não esteja definido nas variáveis do componente.
    $id = isset($variaveisComponents['id']) 
        ? $variaveisComponents['id'] 
        : 'chart-pie-' . $uuid;

    $position = isset($variaveisComponents['position']) 
        ? $variaveisComponents['position'] 
        : 'bottom';

    $width = isset($variaveisComponents['width']) 
        ? $variaveisComponents['width'] 
        : null;

    $height = isset($variaveisComponents['height']) 
        ? $variaveisComponents['height'] 
        : null;

    $callback = isset($variaveisComponents['callback']) 
        ? $variaveisComponents['callback'] 
        : null;

    $idSanitize = preg_replace('/[^A-Za-z0-9]/', '', $id);

    // Define $multiSelect com o valor de 'multiSelect' ou false se não existir.
    includeOnceAsset('css', '/libs/renderComponents/src/components/chart/pie/pie.css');
    
    // Inclui o arquivos JavaScript
    includeOnceAsset('js', '/libs/renderComponents/src/components/chart/chart.js');
    includeOnceAsset('js', '/libs/renderComponents/src/components/chart/chartjs-randcolors.js');
?>
    <div
        id="chart<?= $uuid ?>"
        data-bg="d3f0df"
        data-border="8cd8aa"
        style="<?= !empty($width)? "width: $width;" : '' ?> <?= !empty($height)? "height: $height;" : '' ?>"
    >
        <canvas></canvas>
    </div>
<script>
    const charts<?= $uuid ?> = document.getElementById('chart<?= $uuid ?>');
    let dataChat<?= $uuid ?> = null;
    
    function loadChart<?= $idSanitize ?>(data, labels, quantidades = []){
        if (dataChat<?= $uuid ?>) {
            dataChat<?= $uuid ?>.destroy();
        }

        let canvas = charts<?= $uuid ?>.querySelector('canvas');
        let ctx = canvas.getContext('2d');

        let pieChartData = {
            labels : labels,
            datasets : [
                {
                    backgroundColor: generateColors(data.length),
                    data: data,
                }
            ]
        }

        dataChat<?= $uuid ?> = new Chart(ctx, {
            type: "pie",
            data: pieChartData,
            options: {
                responsive: true,
                maintainAspectRatio: false, 
                legend: {
                    position: '<?= $position ?>',
                    display: true,
                },
                tooltips: {
                    callbacks: {
                        label: function(tooltipItem, chartData){
                            return <?= $callback ?>(tooltipItem, chartData, quantidades);
                        },
                    },
                }
            }
        });
    }

</script>