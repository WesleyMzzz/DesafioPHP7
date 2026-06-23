<?php
class viagem {
    private string $origem;
    private string $destino;
    private float $distancia;
    private float $tempoHoras;
    private string $tipoVeiculo;
    private float $consumo;
    private float $precoCombustivel;

    public function __construct(
        string $origem,
        string $destino,
        float $distancia,
        float $tempoHoras,
        string $tipoVeiculo,
        float $consumo,
        float $precoCombustivel
    ) {
        $this->origem = $origem;
        $this->destino = $destino;
        $this->distancia = $distancia;
        $this->tempoHoras = $tempoHoras;
        $this->tipoVeiculo = $tipoVeiculo;
        $this->consumo = $consumo;
        $this->precoCombustivel = $precoCombustivel;
    }

    public function calcularVelocidadeMedia(): float {
        if ($this->tempoHoras <= 0) {
            return 0;
        }
        return $this->distancia / $this->tempoHoras;
    }

    public function calcularConsumoEstimado(): float {
        if ($this->consumo <= 0) {
            return 0;
        }
        return $this->distancia / $this->consumo;
    }

    public function calcularCustoViagem(): float {
        return $this->calcularConsumoEstimado() * $this->precoCombustivel;
    }

    public function exibirDetalhes(): string {
        $velocidade = $this->calcularVelocidadeMedia();
        $litros = $this->calcularConsumoEstimado();
        $custo = $this->calcularCustoViagem();

        return "<div class=\"result\">"
            . "<p><strong>Origem:</strong> " . htmlspecialchars($this->origem) . "</p>"
            . "<p><strong>Destino:</strong> " . htmlspecialchars($this->destino) . "</p>"
            . "<p><strong>Tipo de Veículo:</strong> " . htmlspecialchars($this->tipoVeiculo) . "</p>"
            . "<p><strong>Distância:</strong> " . number_format($this->distancia, 2, ',', '.') . " km</p>"
            . "<p><strong>Tempo Estimado:</strong> " . number_format($this->tempoHoras, 2, ',', '.') . " h</p>"
            . "<p><strong>Velocidade Média:</strong> " . number_format($velocidade, 2, ',', '.') . " km/h</p>"
            . "<p><strong>Consumo Estimado:</strong> " . number_format($litros, 2, ',', '.') . " L</p>"
            . "<p><strong>Custo da Viagem:</strong> R$ " . number_format($custo, 2, ',', '.') . "</p>"
            . "</div>";
    }
}
?>