<?php require_once 'carro.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Carro</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Detalhes do Carro</h2>
        <form action="" method="post">
            Modelo: <input type="text" name="modelo" required><br><br>
            Combustível: <input type="text" name="combustivel" required><br><br>
            Tanque Cheio: <input type="number" step="0.01" name="tanqueCheio" required><br><br>
            Consumo: <input type="number" step="0.01" name="consumo" required><br><br>
            Km Rodados: <input type="number" name="kmRodados" required><br><br>
            Preço do Combustível: <input type="number" step="0.01" name="precoCombustivel" required><br><br>
            <input type="submit" value="Calcular Detalhes">
        </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $carro = new carro($_POST['modelo'], $_POST['combustivel'], $_POST['tanqueCheio'], $_POST['consumo']);
        echo "<h3>Detalhes do Carro:</h3>";
        $carro->exibirDetalhes();
    }
    ?>
</body>
</html>