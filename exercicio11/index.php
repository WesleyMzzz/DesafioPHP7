<?php require_once 'calculadoraGeometrica.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Geométrica</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Calculadora Geométrica</h1>
        <form action="" method="post" id="geometriaForm">
            <div class="form-group">
                <label>Figura</label>
                <select name="figura" id="figura" required>
                    <option value="quadrado">Quadrado</option>
                    <option value="retangulo">Retângulo</option>
                    <option value="circulo">Círculo</option>
                </select>
            </div>
            <div class="form-group">
                <label id="labelMedida1">Lado (m)</label>
                <input type="number" step="0.01" name="medida1" id="medida1" required>
            </div>
            <div class="form-group" id="groupMedida2" style="display:none;">
                <label id="labelMedida2">Altura (m)</label>
                <input type="number" step="0.01" name="medida2" id="medida2">
            </div>
            <button type="submit">Calcular Área</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $figura = $_POST['figura'];
            $medida1 = (float) $_POST['medida1'];
            $medida2 = isset($_POST['medida2']) ? (float) $_POST['medida2'] : null;

            $calculadora = new calculadoraGeometrica($figura, $medida1, $medida2);
            echo $calculadora->exibirResultado();
        }
        ?>
    </div>

    <script>
        const figuraSelect = document.getElementById('figura');
        const groupMedida2 = document.getElementById('groupMedida2');
        const labelMedida1 = document.getElementById('labelMedida1');
        const labelMedida2 = document.getElementById('labelMedida2');
        const medida2Input = document.getElementById('medida2');

        function atualizarCampos() {
            const figura = figuraSelect.value;
            if (figura === 'retangulo') {
                groupMedida2.style.display = 'block';
                labelMedida1.textContent = 'Base (m)';
                labelMedida2.textContent = 'Altura (m)';
                medida2Input.required = true;
            } else if (figura === 'quadrado') {
                groupMedida2.style.display = 'none';
                labelMedida1.textContent = 'Lado (m)';
                medida2Input.required = false;
            } else {
                groupMedida2.style.display = 'none';
                labelMedida1.textContent = 'Raio (m)';
                medida2Input.required = false;
            }
        }

        figuraSelect.addEventListener('change', atualizarCampos);
        atualizarCampos();
    </script>
</body>
</html>