<?php
class reservaHotel {
    private string $nome;
    private int $noites;
    private string $tipoQuarto;

    public function __construct(string $nome, int $noites, string $tipoQuarto) {
        $this->nome = $nome;
        $this->noites = $noites;
        $this->tipoQuarto = $tipoQuarto;
    }

    private function getValorDiaria(): float {
        switch ($this->tipoQuarto) {
            case 'simples':
                return 120.0;
            case 'luxo':
                return 200.0;
            case 'suite':
                return 350.0;
            default:
                return 0.0;
        }
    }

    public function calcularTotal(): float {
        return $this->noites * $this->getValorDiaria();
    }

    public function calcularDesconto(): float {
        if ($this->noites > 5) {
            return $this->calcularTotal() * 0.1;
        }

        return 0.0;
    }

    public function calcularTotalFinal(): float {
        return $this->calcularTotal() - $this->calcularDesconto();
    }

    public function exibirDetalhes(): string {
        $valorDiaria = $this->getValorDiaria();
        $total = $this->calcularTotal();
        $desconto = $this->calcularDesconto();
        $totalFinal = $this->calcularTotalFinal();

        return "<div class=\"result\">"
            . "<p>Bem-vindo, <strong>" . htmlspecialchars($this->nome) . "</strong>!</p>"
            . "<p>Tipo de Quarto: <strong>" . ucfirst($this->tipoQuarto) . "</strong></p>"
            . "<p>Valor da Diária: <strong>R$ " . number_format($valorDiaria, 2, ',', '.') . "</strong></p>"
            . "<p>Total de Noites: <strong>" . $this->noites . "</strong></p>"
            . "<p>Total da Hospedagem: <strong>R$ " . number_format($total, 2, ',', '.') . "</strong></p>"
            . "<p>Desconto: <strong>R$ " . number_format($desconto, 2, ',', '.') . "</strong></p>"
            . "<p><strong>Valor Final:</strong> R$ " . number_format($totalFinal, 2, ',', '.') . "</p>"
            . "</div>";
    }
}
?>