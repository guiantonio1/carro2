<?php
require_once __DIR__ . '/InterfaceDao.php';
require_once __DIR__ . '/../modelo/Carro.php';
require_once __DIR__ . '/../util/Conexao.php';

/**
 * DAO (Data Access Object): classe que conversa com o banco de dados.
 * Todo o SQL do projeto fica aqui, separado do menu.
 */
class CarroDao implements InterfaceDao
{
    private PDO $conexao;

    public function __construct()
    {
        $this->conexao = Conexao::getConexao();
    }

    // INSERT: salva um novo carro e guarda o ID gerado no objeto
    public function inserir($carro): bool
    {
        $sql = "INSERT INTO carros (marca, modelo, ano, cor, placa, preco)
                VALUES (:marca, :modelo, :ano, :cor, :placa, :preco)";

        $stmt = $this->conexao->prepare($sql);
        $ok = $stmt->execute([
            ':marca'  => $carro->getMarca(),
            ':modelo' => $carro->getModelo(),
            ':ano'    => $carro->getAno(),
            ':cor'    => $carro->getCor(),
            ':placa'  => $carro->getPlaca(),
            ':preco'  => $carro->getPreco(),
        ]);

        if ($ok) {
            $carro->setId((int) $this->conexao->lastInsertId());
        }
        return $ok;
    }

    // SELECT: devolve um array com todos os carros (objetos Carro)
    public function listar(): array
    {
        $stmt = $this->conexao->query("SELECT * FROM carros ORDER BY id");
        $carros = [];

        while ($linha = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $carros[] = $this->criarCarro($linha);
        }
        return $carros;
    }

    // SELECT ... WHERE id: devolve um carro ou null se não existir
    public function buscarPorId(int $id): ?Carro
    {
        $stmt = $this->conexao->prepare("SELECT * FROM carros WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $linha = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($linha) {
            return $this->criarCarro($linha);
        }
        return null;
    }

    // UPDATE: altera os dados de um carro que já existe
    public function atualizar($carro): bool
    {
        $sql = "UPDATE carros
                SET marca = :marca, modelo = :modelo, ano = :ano,
                    cor = :cor, placa = :placa, preco = :preco
                WHERE id = :id";

        $stmt = $this->conexao->prepare($sql);
        return $stmt->execute([
            ':marca'  => $carro->getMarca(),
            ':modelo' => $carro->getModelo(),
            ':ano'    => $carro->getAno(),
            ':cor'    => $carro->getCor(),
            ':placa'  => $carro->getPlaca(),
            ':preco'  => $carro->getPreco(),
            ':id'     => $carro->getId(),
        ]);
    }

    // DELETE: apaga o carro. Devolve true se algum registro foi apagado
    public function excluir(int $id): bool
    {
        $stmt = $this->conexao->prepare("DELETE FROM carros WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    // Transforma uma linha do banco em um objeto Carro
    private function criarCarro(array $linha): Carro
    {
        return new Carro(
            (int) $linha['id'],
            $linha['marca'],
            $linha['modelo'],
            (int) $linha['ano'],
            $linha['cor'],
            $linha['placa'],
            (float) $linha['preco']
        );
    }
}
