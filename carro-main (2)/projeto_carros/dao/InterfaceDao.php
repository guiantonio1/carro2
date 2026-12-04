<?php
/**
 * Interface DAO: define quais operações toda classe DAO precisa ter.
 * É o "contrato" que a CarroDao deve cumprir.
 */
interface InterfaceDao
{
    public function inserir($objeto): bool;
    public function listar(): array;
    public function buscarPorId(int $id);
    public function atualizar($objeto): bool;
    public function excluir(int $id): bool;
}
