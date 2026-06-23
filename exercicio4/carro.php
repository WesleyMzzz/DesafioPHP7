<?php
class carro {
    private string $modelo;
    private string $combustivel;
    private float $tanqueCheio;
    private float $consumo;

    public function __construct(string $modelo, string $combustivel, float $tanqueCheio, float $consumo) {
        $this->modelo = $modelo;
        $this->combustivel = $combustivel;
        $this->tanqueCheio = $tanqueCheio;
        $this->consumo = $consumo;
    }

    public function calcularAutonomia(): float {
        return $this->tanqueCheio * $this->consumo;
    }

    public function calcularCustoPorKm(float $precoCombustivel): float {
        return $precoCombustivel / $this->consumo;
    }

    public function precisaRevisao(int $kmRodados): bool {
        return $kmRodados >= 10000;
    }

    public function exibirDetalhes(): void {
        echo "Modelo: " . $this->modelo . "\n";
        echo "Consumo: " . $this->consumo . " km/l\n";
        echo "Autonomia: " . $this->calcularAutonomia() . " km\n";
        echo "Status de Revisão: " . ($this->precisaRevisao(10000) ? "Necessita Revisão" : "Não Necessita Revisão") . "\n";
    }
}
?>