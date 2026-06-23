<?php
class pedido {
    private string $produto;
    private int $quantidade;
    private float $precoUnitario;
    private string $tipoCliente;

    public function __construct(string $produto, int $quantidade, float $precoUnitario, string $tipoCliente) {
        $this->produto = $produto;
        $this->quantidade = $quantidade;
        $this->precoUnitario = $precoUnitario;
        $this->tipoCliente = $tipoCliente;
    }

    public function calcularTotalBruto(): float {
        return $this->quantidade * $this->precoUnitario;
    }
    
    public function calcularDesconto(): float {
        $totalBruto = $this->calcularTotalBruto();
        if ($this->tipoCliente === 'VIP') {
            return $totalBruto * 0.1;
        }
        return 0;
    }

    public function calcularImposto(): float {
        $totalBruto = $this->calcularTotalBruto();
        return $totalBruto * 0.08;
    }

    public function calcularTotalFinal(): float {
        return $this->calcularTotalBruto() - $this->calcularDesconto() + $this->calcularImposto();
    }

    public function exibirDetalhes(): void {
        echo "Produto: " . $this->produto . "\n";
        echo "Total Bruto: R$ " . number_format($this->calcularTotalBruto(), 2) . "\n";
        echo "Desconto: R$ " . number_format($this->calcularDesconto(), 2) . "\n";
        echo "Imposto: R$ " . number_format($this->calcularImposto(), 2) . "\n";
        echo "Total Final: R$ " . number_format($this->calcularTotalFinal(), 2) . "\n";
    }
}
?>