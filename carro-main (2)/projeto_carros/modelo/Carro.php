<?php
require_once __DIR__ . '/Exibivel.php';

class Carro 
{   
    protected ?int $id;
    protected string $marca;
    protected string $modelo;
    protected int $ano;
    private string $cor;
    private string $placa;
    private float $preco;

    public function __construct(?int $id, string $marca, string $modelo, int $ano,
                                string $cor, string $placa, float $preco)
    {
        $this->id = $id;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
        $this->cor = $cor;
        $this->placa = $placa;
        $this->preco = $preco;
    }
    public function __construct1(?int $id, string $marca, string $modelo, int $ano)
    {
        $this->id = $id;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
    }


    public function getCor(): string { return $this->cor; }
    public function setCor(string $cor): void { $this->cor = $cor; }
    public function getPlaca(): string { return $this->placa; }
    public function setPlaca(string $placa): void { $this->placa = $placa; }
    public function getPreco(): float { return $this->preco; }
    public function setPreco(float $preco): void { $this->preco = $preco; }

    
    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }
    public function getMarca(): string { return $this->marca; }
    public function setMarca(string $marca): void { $this->marca = $marca; }
    public function getModelo(): string { return $this->modelo; }
    public function setModelo(string $modelo): void { $this->modelo = $modelo; }
    public function getAno(): int { return $this->ano; }
    public function setAno(int $ano): void { $this->ano = $ano; }

    // Polimorfismo: implementação própria do método da interface
    public function exibir(): string
    {
        return sprintf(
            "ID: %d | %s %s (%d) | Cor: %s | Placa: %s | Preço: R$ %s",
            $this->id, $this->marca, $this->modelo, $this->ano,
            $this->cor, $this->placa, number_format($this->preco, 2, ',', '.')
        );
    }
}
