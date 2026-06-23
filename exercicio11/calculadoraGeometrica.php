<?php
class calculadoraGeometrica {
    private string $figura;
    private float $medida1;
    private ?float $medida2;

    public function __construct(string $figura, float $medida1, ?float $medida2 = null) {
        $this->figura = $figura;
        $this->medida1 = $medida1;
        $this->medida2 = $medida2;
    }

    public function calcularArea(): float {
        switch ($this->figura) {
            case 'quadrado':
                return $this->medida1 * $this->medida1;
            case 'retangulo':
                return ($this->medida2 ?? 0) * $this->medida1;
            case 'circulo':
                return pi() * $this->medida1 * $this->medida1;
            default:
                return 0.0;
        }
    }

    public function getTipoFigura(): string {
        switch ($this->figura) {
            case 'quadrado':
                return 'Quadrado';
            case 'retangulo':
                return 'Retângulo';
            case 'circulo':
                return 'Círculo';
            default:
                return 'Figura desconhecida';
        }
    }

    public function exibirResultado(): string {
        $area = $this->calcularArea();
        return "<div class=\"result\">"
            . "<p><strong>Figura:</strong> " . $this->getTipoFigura() . "</p>"
            . "<p><strong>Área:</strong> " . number_format($area, 2, ',', '.') . "</p>"
            . "</div>";
    }
}
?>