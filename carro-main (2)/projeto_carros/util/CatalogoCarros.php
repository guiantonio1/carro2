<?php
/**
 * Lista de modelos de carro que o usuário pode escolher no cadastro.
 * Cada modelo tem um nome e uma marca.
 */
class CatalogoCarros
{
    private static array $modelos = [
        1  => ['nome' => 'Gol',     'marca' => 'Volkswagen'],
        2  => ['nome' => 'Onix',    'marca' => 'Chevrolet'],
        3  => ['nome' => 'Uno',     'marca' => 'Fiat'],
        4  => ['nome' => 'Corolla', 'marca' => 'Toyota'],
        5  => ['nome' => 'HB20',    'marca' => 'Hyundai'],
        6  => ['nome' => 'Civic',   'marca' => 'Honda'],
        7  => ['nome' => 'Fiesta',  'marca' => 'Ford'],
        8  => ['nome' => 'Sandero', 'marca' => 'Renault'],
        9  => ['nome' => 'Polo',    'marca' => 'Volkswagen'],
        10 => ['nome' => 'Compass', 'marca' => 'Jeep'],
    ];

    // Mostra as opções na tela
    public static function exibir(): void
    {
        echo "Escolha o modelo do carro:\n";
        foreach (self::$modelos as $numero => $modelo) {
            echo "  " . $numero . " - " . $modelo['nome'] . " (" . $modelo['marca'] . ")\n";
        }
    }

    // Devolve o modelo escolhido (ou null se o número não existir)
    public static function obter(int $opcao): ?array
    {
        return self::$modelos[$opcao] ?? null;
    }

    // Quantidade de opções (usado para validar a escolha)
    public static function total(): int
    {
        return count(self::$modelos);
    }
}
