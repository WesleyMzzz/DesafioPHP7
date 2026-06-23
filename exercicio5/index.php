<?php require_once 'produto.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estoque de Produto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Estoque de Produtos</h2>
        <form action="" method="post">
            Nome: <input type="text" name="nome" required><br><br>
            Quantidade: <input type="number" name="quantidade" required><br><br>
            Valor Unitário: <input type="number" step="0.01" name="valorUnitario" required><br><br>
            <input type="submit" value="Calcular Detalhes">
        </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $produto = new produto($_POST['nome'], $_POST['quantidade'], $_POST['valorUnitario']);
        echo "<h3>Detalhes do Produto:</h3>";
        $produto->exibirEstoque();
    }
    ?>
</body>
</html>