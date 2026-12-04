<?php
/**
 * Funções para ler e validar o que o usuário digita no terminal.
 * Assim o código do menu (execucao.php) fica mais limpo.
 */
class Entrada
{
    // Lê um texto qualquer
    public static function lerTexto(string $mensagem): string
    {
        echo $mensagem;
        return trim((string) fgets(STDIN));
    }

    // Lê um número inteiro (repete até o usuário digitar certo)
    public static function lerInteiro(string $mensagem): int
    {
        do {
            $valor = self::lerTexto($mensagem);
            $valido = is_numeric($valor) && (int) $valor == $valor;
            if (!$valido) {
                echo "Valor inválido. Digite um número inteiro.\n";
            }
        } while (!$valido);

        return (int) $valor;
    }

    // Lê um número com vírgula ou ponto (ex: 35000,50)
    public static function lerDecimal(string $mensagem): float
    {
        do {
            $valor = str_replace(',', '.', self::lerTexto($mensagem));
            $valido = is_numeric($valor) && $valor > 0;
            if (!$valido) {
                echo "Valor inválido. Digite um número maior que zero.\n";
            }
        } while (!$valido);

        return (float) $valor;
    }

    // Lê um número inteiro dentro de um intervalo (ex: opção de 1 a 10)
    public static function lerOpcao(string $mensagem, int $minimo, int $maximo): int
    {
        do {
            $numero = self::lerInteiro($mensagem);
            $valido = $numero >= $minimo && $numero <= $maximo;
            if (!$valido) {
                echo "Opção inválida. Digite um número de $minimo a $maximo.\n";
            }
        } while (!$valido);

        return $numero;
    }

    // Lê o ano do carro e confere se é um ano possível
    public static function lerAno(string $mensagem): int
    {
        $anoMaximo = (int) date('Y') + 1; // carros do ano seguinte já podem existir
        return self::lerOpcao($mensagem, 1950, $anoMaximo);
    }

    // Lê a placa (7 letras/números, ex: ABC1D23) e já deixa em maiúsculo
    public static function lerPlaca(string $mensagem): string
    {
        do {
            $placa = strtoupper(self::lerTexto($mensagem));
            $valido = preg_match('/^[A-Z0-9]{7}$/', $placa) === 1;
            if (!$valido) {
                echo "Placa inválida. Use 7 letras ou números (ex: ABC1D23).\n";
            }
        } while (!$valido);

        return $placa;
    }

    // Pergunta sim ou não e devolve true/false
    public static function confirmar(string $mensagem): bool
    {
        $resposta = strtolower(self::lerTexto($mensagem . " (s/n): "));
        return $resposta === 's';
    }
}
