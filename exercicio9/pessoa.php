<?php

class pessoa {
    private string $nome;
    private float $peso;
    private float $altura;

    public function __construct(string $nome, float $peso, float $altura) {
        $this->nome = $nome;
        $this->peso = $peso;
        $this->altura = $altura;
    }

    public function calcularIMC() {
        return $this->peso / pow($this->altura, 2);
    }

    public function classificarIMC() {
        $imc = $this->calcularIMC();
    if ($imc < 18.5) return "Abaixo do peso";
    if ($imc < 25.0) return "Peso normal";
    if ($imc < 30.0) return "Sobrepeso";
    return "Obesidade";
    }

    public function exibirDetalhes() {
        $imc = $this->calcularIMC();
        $classificacao = $this->classificarIMC();

        return "<div class=\"result\">"
            . "<p><strong>Nome:</strong> " . htmlspecialchars($this->nome) . "</p>"
            . "<p><strong>IMC:</strong> " . number_format($imc, 2, ',', '.') . "</p>"
            . "<p><strong>Classificação:</strong> " . htmlspecialchars($classificacao) . "</p>"
            . "</div>";
    }
}

?>