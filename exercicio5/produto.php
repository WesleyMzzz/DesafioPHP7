<?php
class produto {
    private string $nome;
    private int $quantidade;
    private float $valorUnitario;

    public function __construct(string $nome, int $quantidade, float $valorUnitario) {
        $this->nome = $nome;
        $this->quantidade = $quantidade;
        $this->valorUnitario = $valorUnitario;
    }

    public function darEntrada (int $quantidade) {
        $this->quantidade += $quantidade;
}

    public function darSaida (int $quantidade) {
        if ($quantidade <= $this->quantidade) {
            $this->quantidade -= $quantidade;
        } else {
            echo "Quantidade insuficiente em estoque.";
        }
    }

    public function calcularValorTotal(): float {
        return $this->quantidade * $this->valorUnitario;
    }

    public function exibirEstoque(): void {
        echo "Produto: " . $this->nome . "\n";
        echo "Quantidade em Estoque: " . $this->quantidade . "\n";
        echo "Valor Unitário: R$ " . number_format($this->valorUnitario, 2, ',', '.') . "\n";
        echo "Valor Total em Estoque: R$ " . number_format($this->calcularValorTotal(), 2, ',', '.') . "\n";
    }
}
?>