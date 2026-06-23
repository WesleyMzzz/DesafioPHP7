<?php require_once 'reservaHotel.php'; ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reserva de Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Reserva de Hotel</h1>
        <form action="" method="post">
            <div class="form-group">
                <label>Nome do Hóspede</label>
                <input type="text" name="nome" required>
            </div>
            <div class="form-group">
                <label>Número de Noites</label>
                <input type="number" name="noites" min="1" required>
            </div>
            <div class="form-group">
                <label>Tipo de Quarto</label>
                <select name="tipoQuarto" required>
                    <option value="simples">Simples</option>
                    <option value="luxo">Luxo</option>
                    <option value="suite">Suíte</option>
                </select>
            </div>
            <button type="submit">Calcular Reserva</button>
        </form>

        <?php
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $reserva = new reservaHotel(
                $_POST['nome'],
                (int) $_POST['noites'],
                $_POST['tipoQuarto']
            );

            echo $reserva->exibirDetalhes();
        }
        ?>
    </div>
</body>
</html>
