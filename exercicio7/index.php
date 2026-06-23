<?php require_once 'viagem.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planejamento de Viagem</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Planejamento de Viagem</h1>
        <form action="" method="post">
            <div class="form-group">
                <label>Origem</label>
                <input type="text" name="origem" required>
            </div>
            <div class="form-group">
                <label>Destino</label>
                <input type="text" name="destino" required>
            </div>
            <div class="form-group">
                <label>Distância (km)</label>
                <input type="number" step="0.01" name="distancia" required>
            </div>
            <div class="form-group">
                <label>Tempo Estimado (h)</label>
                <input type="number" step="0.01" name="tempoHoras" required>
            </div>
            <div class="form-group">
                <label>Tipo de Veículo</label>
                <input type="text" name="tipoVeiculo" required>
            </div>
            <div class="form-group">
                <label>Consumo do Veículo (km/L)</label>
                <input type="number" step="0.01" name="consumo" required>
            </div>
            <div class="form-group">
                <label>Preço do Combustível (R$)</label>
                <input type="number" step="0.01" name="precoCombustivel" required>
            </div>
            <button type="submit">Calcular Viagem</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $viagem = new viagem(
                $_POST['origem'],
                $_POST['destino'],
                (float) $_POST['distancia'],
                (float) $_POST['tempoHoras'],
                $_POST['tipoVeiculo'],
                (float) $_POST['consumo'],
                (float) $_POST['precoCombustivel']
            );

            echo $viagem->exibirDetalhes();
        }
        ?>
    </div>
</body>
</html>
