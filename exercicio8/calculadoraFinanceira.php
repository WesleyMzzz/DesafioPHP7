<?php
class calculadoraFinanceira{
    private float $valorCompra;
    private int $parcelas;
    private float $taxaJuros;

    public function __construct(float $valorCompra, int $parcelas, float $taxaJuros){
        $this->valorCompra = $valorCompra;
        $this->parcelas = $parcelas;
        $this->taxaJuros = $taxaJuros;
    }

    public function calcularParcelaJuros(): float{
        $totalJuros = $this->valorCompra * pow((1 + $this->taxaJuros), $this->parcelas);
        return $totalJuros / $this->parcelas;
    }

    public function calcularTotalAPagar(): float{
        return $this->calcularParcelaJuros() * $this->parcelas;
    }

    public function calcularJurosPagos(): float{
        return $this->calcularTotalAPagar() - $this->valorCompra;
    }

    public function exibirDetalhes(): string{
        $parcela = $this->calcularParcelaJuros();
        $total = $this->calcularTotalAPagar();

        return "<div class=\"result\">"
            . "<p><strong>Valor da Compra:</strong> R$ " . number_format($this->valorCompra, 2, ',', '.') . "</p>"
            . "<p><strong>Valor de cada parcela:</strong> R$ " . number_format($this->calcularParcelaJuros(), 2, ',', '.') . "</p>"
            . "<p><strong>Total de Juros Pagos:</strong> R$ " . number_format($this->calcularJurosPagos(), 2, ',', '.') . "</p>"
            . "<p><strong>Total a Pagar:</strong> R$ " . number_format($total, 2, ',', '.') . "</p>"
            . "</div>";
    }
}

?>