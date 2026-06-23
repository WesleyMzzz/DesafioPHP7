<!DOCTYPE html>
<html lang="pt-br"> 
<head>
    <meta charset="UTF-8">
    <title>Cadastro e média de Aluno</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        margin: 0;
        padding: 20px;
    }

    .container {
        max-width: 600px;
        margin: auto;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h1 {
        text-align: center;
        color: #333;
    }

    .form-group {
        margin-bottom: 15px;
    }

    label {
        display: block;
        margin-bottom: 5px;
        color: #555;
    }

    input[type="text"],
    input[type="number"] {
        width: 100%;
        padding: 8px;
        box-sizing: border-box;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    button {
        width: 100%;
        padding: 10px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    button:hover {
        background-color: #218838;
    }

    .result {
        margin-top: 20px;
        padding: 15px;
        background-color: #e9ecef;
        border-left: 5px solid #28a745;
    }
    .status-aprovado {
        color: #28a745;
        font-weight: bold;
    }
    .status-reprovado {
        color: #dc3545;
        font-weight: bold;
    }
    .status-recuperacao {
        color: #ffc107;
        font-weight: bold;
    }
</style>
</head>
<body>
    <div class="container">
        <h1>Cadastro e média de Aluno</h1>
        <form method="post">
            <div class="form-group">
                <label>Nome do Aluno</label>
                <input type="text" name="nome" required>
            </div>
            <div class="form-group">
                <label>Disciplina</label>
                <input type="text" name="disciplina" required>
            </div>
            <div class="form-group">
                <label>Nota 1</label>
                <input type="number" step="0.01" name="nota1" required>
            </div>
            <div class="form-group">
                <label>Nota 2</label>
                <input type="number" step="0.01" name="nota2" required>
            </div>
            <div class="form-group">
                <label>Nota 3</label>
                <input type="number" step="0.01" name="nota3" required>
            </div>
            <button type="submit">Calcular Média</button>
        </form>

        <?php
        class Aluno {
            private $nome;
            private $disciplina;
            private $nota1;
            private $nota2;
            private $nota3;

            public function __construct($nome, $disciplina, $nota1, $nota2, $nota3) {
                $this->nome = $nome;
                $this->disciplina = $disciplina;
                $this->nota1 = $nota1;
                $this->nota2 = $nota2;
                $this->nota3 = $nota3;
            }

            public function calcularMedia() {
                return ($this->nota1 + $this->nota2 + $this->nota3) / 3;
            }

            public function exibirDetalhes() {
                $media = $this->calcularMedia();
                $status = '';
                $classe = '';

                if ($media >= 7) {
                    $status = 'APROVADO';
                    $classe = 'status-aprovado';
                } elseif ($media >= 5) {
                    $status = 'RECUPERAÇÃO';
                    $classe = 'status-recuperacao';
                } else {
                    $status = 'REPROVADO';
                    $classe = 'status-reprovado';
                }

                return "<div class=\"result\">" .
                       "<p><strong>Nome:</strong> " . htmlspecialchars($this->nome) . "</p>" .
                       "<p><strong>Disciplina:</strong> " . htmlspecialchars($this->disciplina) . "</p>" .
                       "<p><strong>Média:</strong> " . number_format($media, 2, ',', '.') . "</p>" .
                       "<p><strong>Status:</strong> <span class=\"$classe\">$status</span></p>" .
                       "</div>";
            }
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $aluno = new Aluno(
                $_POST['nome'],
                $_POST['disciplina'],
                (float)$_POST['nota1'],
                (float)$_POST['nota2'],
                (float)$_POST['nota3']
            );

            echo "<h3 class=\"muted\">Resultado:</h3>";
            echo $aluno->exibirDetalhes();
        }
        ?>

    </div>
</body>

</html>