<?php require_once 'calculadoraFinanceira.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora Financeira</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Calculadora Financeira</h1>
        <form action="" method="post">
            <div class="form-group">
                <label>Valor da Compra</label>
                <input type="number" step="0.01" name="valorCompra" required>
            </div>
            <div class="form-group">
                <label>Número de Parcelas</label>
                <input type="number" name="parcelas" required>
            </div>
            <div class="form-group">
                <label>Taxa de Juros (em decimal, ex: 0.05 para 5%)</label>
                <input type="number" step="0.01" name="taxaJuros" required>
            </div>
            <button type="submit">Calcular</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $calculadora = new calculadoraFinanceira(
                (float) $_POST['valorCompra'],
                (int) $_POST['parcelas'],
                (float) $_POST['taxaJuros']
            );

            echo $calculadora->exibirDetalhes();
        }
        ?>
    </div>
</body>
</html>
