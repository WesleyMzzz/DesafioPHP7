<?php require_once 'funcionario.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Funcionário</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Cadastro de Funcionário</h1>
        <form method="post">
            <div class="form-group">
                <label>Nome</label>
                <input type="text" name="nome" required>
            </div>
            <div class="form-group">
                <label>Cargo</label>
                <input type="text" name="cargo" required>
            </div>
            <div class="form-group">
                <label>Salário</label>
                <input type="number" step="0.01" name="salario" required>
            </div>
            <div class="form-group">
                <label>Carga Horária Semanal</label>
                <input type="number" name="carga" required>
            </div>
            <div class="form-group">
                <label>Bônus</label>
                <input type="number" step="0.01" name="bonus" required>
            </div>
            <div class="form-group">
                <label>Horas Extras</label>
                <input type="number" name="extras" required>
            </div>
            <button type="submit">Calcular</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $func = new Funcionario(
                $_POST['nome'],
                $_POST['cargo'],
                (float)$_POST['salario'],
                (int)$_POST['carga']
            );

            echo "<h3 class=\"muted\">Resultado:</h3>";
            echo $func->exibirDetalhes((float)$_POST['bonus'], (int)$_POST['extras']);
        }
        ?>

    </div>
</body>
</html>