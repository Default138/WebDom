<?php
#Classe DAO para o model de Modelo

require_once(__DIR__ . "/../util/Connection.php");
require_once(__DIR__ . "/../model/Modelo.php");

class ModeloDAO {

    private PDO $conexao;

    public function __construct() {
        $this->conexao = Connection::getConnection();
    }

    public function listByMarca(int $idMarca) {
        $sql = "SELECT * FROM modelos WHERE id_marca = ? ORDER BY nome";
        $stm = $this->conexao->prepare($sql);
        $stm->execute([$idMarca]);

        $modelos = array();
        foreach ($stm->fetchAll() as $reg) {
            $modelos[] = $this->mapBancoParaObjeto($reg);
        }
        return $modelos;
    }

    //Procura um modelo já cadastrado com a mesma marca, nome e categoria (ou null).
    //O MySQL compara sem diferenciar maiúsculas de minúsculas: "corolla" = "Corolla"
    public function find(string $nome, int $idMarca, string $categoria) {
        $sql = "SELECT * FROM modelos WHERE id_marca = ? AND nome = ? AND categoria = ?";
        $stm = $this->conexao->prepare($sql);
        $stm->execute([$idMarca, $nome, $categoria]);

        $reg = $stm->fetch();
        return $reg ? $this->mapBancoParaObjeto($reg) : null;
    }

    //Cadastra um novo modelo. Retorna a mensagem de erro, ou null se deu certo.
    //Em caso de sucesso, o ID gerado é colocado no próprio objeto.
    public function save(Modelo $m) {
        $sql = "INSERT INTO modelos (nome, categoria, id_marca) VALUES (?, ?, ?)";
        try {
            $this->conexao->prepare($sql)->execute([
                $m->getNome(), $m->getCategoria(), $m->getMarca()->getId()
            ]);
            $m->setId((int) $this->conexao->lastInsertId());
        } catch (PDOException $e) {
            return "Erro ao gravar o modelo na base de dados.";
        }
        return null;
    }

    private function mapBancoParaObjeto(array $reg) {
        return (new Modelo($reg['id']))
                    ->setNome($reg['nome'])
                    ->setCategoria($reg['categoria'])
                    ->setMarca(new Marca($reg['id_marca']));
    }
}