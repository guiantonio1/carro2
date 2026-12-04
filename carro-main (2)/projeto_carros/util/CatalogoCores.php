<?php
/**
 * Lista de cores que o usuário pode escolher no cadastro.
 */
class CatalogoCores
{
    private static array $cores = [
        1  => 'Branco',
        2  => 'Preto',
        3  => 'Prata',
        4  => 'Cinza',
        5  => 'Vermelho',
        6  => 'Azul',
        7  => 'Verde',
        8  => 'Amarelo',
        9  => 'Laranja',
        10 => 'Marrom',
    ];

    public static function exibir(): void
    {
        echo "Escolha a cor do carro:\n";
        foreach (self::$cores as $numero => $cor) {
            echo "  " . $numero . " - " . $cor . "\n";
        }
    }

    public static function obter(int $opcao): ?string
    {
        return self::$cores[$opcao] ?? null;
    }

    public static function total(): int
    {
        return count(self::$cores);
    }
}
