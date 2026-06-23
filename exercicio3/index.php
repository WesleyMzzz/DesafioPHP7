<?php require_once 'pedido.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumo do Pedido</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Resumo do Pedido</h2>
        <form action="" method="post">
            Nome do Produto: <input type="text" name="produto" required><br><br>
            Quantidade: <input type="number" name="quantidade" required><br><br>
            Preço Unitário: <input type="number" step="0.01" name="precoUnitario" required><br><br>
            Tipo de Cliente: <select name="tipoCliente" required>
                <option value="Regular">Regular</option>
                <option value="VIP">VIP</option>
            </select><br><br>
            <input type="submit" value="Calcular Resumo">
        </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $pedido = new pedido($_POST['produto'], $_POST['quantidade'], $_POST['precoUnitario'], $_POST['tipoCliente']);
        echo "<h3>Detalhes do Pedido:</h3>" . $pedido->exibirDetalhes();
    }
    ?>
</body>
</html>