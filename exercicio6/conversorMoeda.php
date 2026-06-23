<?php
class conversorMoeda {
    private float $valor;
    private string $moedaDestino;

    public function __construct(float $valor, string $moedaDestino) {
        $this->valor = $valor;
        $this->moedaDestino = $moedaDestino;
    }

    public function converter(): float {
        $cotacoes = [
            'USD' => 5.16,
            'EUR' => 5.89,
        ];
        return $this->valor / $cotacoes[$this->moedaDestino];
    }

    public function exibirResultado(): void {
        $valorConvertido = $this->converter();
        echo "Valor Original: " . number_format($this->valor, 2) . " BRL<br>";
        echo "Valor Convertido: " . number_format($valorConvertido, 2) . " " . $this->moedaDestino . "<br>";
    }
}

?>