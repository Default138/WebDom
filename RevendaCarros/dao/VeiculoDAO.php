<?php
#Classe DAO para o model de Veiculo

require_once(__DIR__ . "/../util/Connection.php");
require_once(__DIR__ . "/../model/Veiculo.php");

class VeiculoDAO {

    private const SQL_VEICULO =
        "SELECT v.*, m.nome AS modelo_nome, m.categoria AS modelo_categoria, m.id_marca," .
        "       ma.nome AS marca_nome, ma.pais AS marca_pais" .
        " FROM veiculos v" .
        " JOIN modelos m ON (m.id = v.id_modelo)" .
        " JOIN marcas ma ON (ma.id = m.id_marca)";

    private PDO $conexao;

    public function __construct() {
        $this->conexao = Connection::getConnection();
    }

    public function list() {
        $stm = $this->conexao->prepare(self::SQL_VEICULO . " ORDER BY v.id DESC");
        $stm->execute();
        return $this->mapBancoParaObjeto($stm->fetchAll());
    }

    public function findById(int $id) {
        $stm = $this->conexao->prepare(self::SQL_VEICULO . " WHERE v.id = ?");
        $stm->execute([$id]);
        $veiculos = $this->mapBancoParaObjeto($stm->fetchAll());

        return count($veiculos) > 0 ? $veiculos[0] : null;
    }

    //Retorna o veículo com a placa informada (ou null)
    public function findByPlaca(string $placa) {
        $stm = $this->conexao->prepare(self::SQL_VEICULO . " WHERE v.placa = ?");
        $stm->execute([$placa]);
        $veiculos = $this->mapBancoParaObjeto($stm->fetchAll());

        return count($veiculos) > 0 ? $veiculos[0] : null;
    }

    public function save(Veiculo $v) {
        $sql = "INSERT INTO veiculos (placa, ano, cor, km, preco, id_modelo, imagem)" .
               " VALUES (?, ?, ?, ?, ?, ?, ?)";
        try {
            $this->conexao->prepare($sql)->execute([
                $v->getPlaca(), $v->getAno(), $v->getCor(),
                $v->getKm(), $v->getPreco(), $v->getModelo()->getId(), $v->getImagem()
            ]);
        } catch (PDOException $e) {
            return "Erro ao gravar os dados na base de dados.";
        }
        return null;
    }

    public function update(Veiculo $v) {
        $sql = "UPDATE veiculos SET placa = ?, ano = ?, cor = ?, km = ?," .
               " preco = ?, id_modelo = ?, imagem = ? WHERE id = ?";
        try {
            $this->conexao->prepare($sql)->execute([
                $v->getPlaca(), $v->getAno(), $v->getCor(), $v->getKm(),
                $v->getPreco(), $v->getModelo()->getId(), $v->getImagem(), $v->getId()
            ]);
        } catch (PDOException $e) {
            return "Erro ao gravar os dados na base de dados.";
        }
        return null;
    }

    public function deleteById(int $id) {
        try {
            $this->conexao->prepare("DELETE FROM veiculos WHERE id = ?")->execute([$id]);
        } catch (PDOException $e) {
            return "Erro ao excluir o veículo da base de dados.";
        }
        return null;
    }

    private function mapBancoParaObjeto(array $result) {
        $veiculos = array();
        foreach ($result as $reg) {
            $marca = (new Marca($reg['id_marca']))
                        ->setNome($reg['marca_nome'])
                        ->setPais($reg['marca_pais']);

            $modelo = (new Modelo($reg['id_modelo']))
                        ->setNome($reg['modelo_nome'])
                        ->setCategoria($reg['modelo_categoria'])
                        ->setMarca($marca);

            $veiculos[] = (new Veiculo())
                        ->setId($reg['id'])
                        ->setPlaca($reg['placa'])
                        ->setAno($reg['ano'])
                        ->setCor($reg['cor'])
                        ->setKm($reg['km'])
                        ->setPreco((float) $reg['preco'])
                        ->setImagem($reg['imagem'])
                        ->setModelo($modelo);
        }
        return $veiculos;
    }
}
