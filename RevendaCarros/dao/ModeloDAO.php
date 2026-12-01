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
            $modelos[] = (new Modelo($reg['id']))
                            ->setNome($reg['nome'])
                            ->setCategoria($reg['categoria'])
                            ->setMarca(new Marca($reg['id_marca']));
        }
        return $modelos;
    }
}
