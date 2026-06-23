<?php require_once 'conversorMoeda.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Moeda</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Conversor de Moeda</h2>
        <form action="" method="post">
            Valor em R$: <input type="number" step="0.01" name="valor" required><br><br>
            Converter para: <select name="moedaDestino" required>
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
            </select><br><br>
            <button type="submit">Converter</button>
        </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $conversor = new conversorMoeda($_POST['valor'], $_POST['moedaDestino']);
        echo "<h3>Resultado da Conversão:</h3>";
        $conversor->exibirResultado();
    }
    ?>
</body>
</html>