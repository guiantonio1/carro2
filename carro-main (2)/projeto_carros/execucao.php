<?php
/**
 * Cadastro de Carros - Orientação a Objetos (PHP + MySQL)
 * Como executar no terminal: php execucao.php
 */
require_once __DIR__ . '/modelo/Carro.php';
require_once __DIR__ . '/dao/CarroDao.php';
require_once __DIR__ . '/util/Entrada.php';
require_once __DIR__ . '/util/CatalogoCarros.php';
require_once __DIR__ . '/util/CatalogoCores.php';

// ---------- Conexão com o banco ----------
try {
    $dao = new CarroDao();
} catch (PDOException $e) {
    exit("Erro ao conectar no banco: " . $e->getMessage() . "\n");
}

// ---------- Funções do programa ----------

// Mostra o menu principal
function mostrarMenu(): void
{
    echo "\n===== CADASTRO DE CARROS =====\n";
    echo "1 - Inserir carro\n";
    echo "2 - Listar todos os carros\n";
    echo "3 - Buscar carro por ID\n";
    echo "4 - Atualizar preço de um carro\n";
    echo "5 - Excluir carro\n";
    echo "0 - Sair\n";
}

// Opção 1: lê os dados e salva um novo carro
function inserirCarro(CarroDao $dao): void
{
    echo "\n--- Novo carro ---\n";

    // Modelo (nome + marca): o usuário escolhe um número da lista
    CatalogoCarros::exibir();
    $numero = Entrada::lerOpcao("Opção: ", 1, CatalogoCarros::total());
    $modelo = CatalogoCarros::obter($numero);
    echo "Selecionado: " . $modelo['nome'] . " (" . $modelo['marca'] . ")\n\n";

    // Cor: o usuário escolhe um número da lista
    CatalogoCores::exibir();
    $numero = Entrada::lerOpcao("Opção: ", 1, CatalogoCores::total());
    $cor = CatalogoCores::obter($numero);
    echo "Selecionada: " . $cor . "\n\n";

    // Dados digitados pelo usuário (com validação)
    $ano   = Entrada::lerAno("Ano do carro: ");
    $placa = Entrada::lerPlaca("Placa: ");
    $preco = Entrada::lerDecimal("Preço (R$): ");

    // Cria o objeto e manda o DAO salvar
    $carro = new Carro(null, $modelo['marca'], $modelo['nome'], $ano, $cor, $placa, $preco);

    try {
        $dao->inserir($carro);
        echo "\nCarro cadastrado com sucesso! ID: " . $carro->getId() . "\n";
    } catch (PDOException $e) {
        echo "\nNão foi possível cadastrar. Essa placa já existe no sistema?\n";
    }
}

// Opção 2: mostra todos os carros em formato de tabela
function listarCarros(CarroDao $dao): void
{
    echo "\n--- Carros cadastrados ---\n";
    $carros = $dao->listar();

    if (count($carros) == 0) {
        echo "Nenhum carro cadastrado.\n";
        return;
    }

    printf("%-4s %-12s %-10s %-5s %-10s %-8s %s\n",
        "ID", "Marca", "Modelo", "Ano", "Cor", "Placa", "Preço");
    echo str_repeat("-", 66) . "\n";

    $somaPrecos = 0;
    foreach ($carros as $carro) {
        printf("%-4d %-12s %-10s %-5d %-10s %-8s R$ %s\n",
            $carro->getId(),
            $carro->getMarca(),
            $carro->getModelo(),
            $carro->getAno(),
            $carro->getCor(),
            $carro->getPlaca(),
            number_format($carro->getPreco(), 2, ',', '.'));
        $somaPrecos += $carro->getPreco();
    }

    echo str_repeat("-", 66) . "\n";
    echo "Total de carros: " . count($carros) . "\n";
    echo "Valor somado: R$ " . number_format($somaPrecos, 2, ',', '.') . "\n";
}

// Opção 3: busca um carro pelo ID
function buscarCarro(CarroDao $dao): void
{
    $id = Entrada::lerInteiro("\nDigite o ID do carro: ");
    $carro = $dao->buscarPorId($id);

    if ($carro === null) {
        echo "Carro não encontrado.\n";
    } else {
        echo $carro->exibir() . "\n"; // exibir() foi definido na classe Carro
    }
}

// Opção 4: altera o preço de um carro já cadastrado
function atualizarPreco(CarroDao $dao): void
{
    $id = Entrada::lerInteiro("\nDigite o ID do carro: ");
    $carro = $dao->buscarPorId($id);

    if ($carro === null) {
        echo "Carro não encontrado.\n";
        return;
    }

    echo "Carro atual: " . $carro->exibir() . "\n";
    $novoPreco = Entrada::lerDecimal("Novo preço (R$): ");
    $carro->setPreco($novoPreco);

    if ($dao->atualizar($carro)) {
        echo "Preço atualizado com sucesso!\n";
    } else {
        echo "Erro ao atualizar o preço.\n";
    }
}

// Opção 5: exclui um carro (pede confirmação antes)
function excluirCarro(CarroDao $dao): void
{
    $id = Entrada::lerInteiro("\nDigite o ID do carro a excluir: ");
    $carro = $dao->buscarPorId($id);

    if ($carro === null) {
        echo "Carro não encontrado.\n";
        return;
    }

    echo $carro->exibir() . "\n";
    if (Entrada::confirmar("Tem certeza que deseja excluir?")) {
        $dao->excluir($id);
        echo "Carro excluído com sucesso!\n";
    } else {
        echo "Exclusão cancelada.\n";
    }
}

// ---------- Programa principal ----------
do {
    mostrarMenu();
    $opcao = Entrada::lerInteiro("Escolha uma opção: ");

    switch ($opcao) {
        case 1:
            inserirCarro($dao);
            break;
        case 2:
            listarCarros($dao);
            break;
        case 3:
            buscarCarro($dao);
            break;
        case 4:
            atualizarPreco($dao);
            break;
        case 5:
            excluirCarro($dao);
            break;
        case 0:
            echo "Encerrando o programa...\n";
            break;
        default:
            echo "Opção inválida.\n";
    }
} while ($opcao != 0);
