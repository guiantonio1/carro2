<?php
// Responsável por criar a conexão com o MySQL
class Conexao
{
    private static ?PDO $conexao = null;

    private const HOST  = 'localhost';
    private const BANCO = 'banco_carros';
    private const USER  = 'root';
    private const SENHA = 'bancodedados';

    public static function getConexao(): PDO
    {
        if (self::$conexao === null) {
            $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::BANCO . ';charset=utf8mb4';
            self::$conexao = new PDO($dsn, self::USER, self::SENHA, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
        }
        return self::$conexao;
    }
}
