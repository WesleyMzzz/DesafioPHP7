<?php require_once 'pessoa.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMC</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Calculadora de IMC</h1>
        <form action="" method="post">
            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" required>
            </div>
            <div class="form-group">
                <label>Peso (kg)</label>
                <input type="number" step="0.01" name="peso" required>
            </div>
            <div class="form-group">
                <label>Altura (m)</label>
                <input type="number" step="0.01" name="altura" required>
            </div>
            <button type="submit">Calcular IMC</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $pessoa = new pessoa(
                $_POST['nome'],
                (float) $_POST['peso'],
                (float) $_POST['altura']
            );

            echo $pessoa->exibirDetalhes();
        }
        ?>
    </div>
</body>
</html>