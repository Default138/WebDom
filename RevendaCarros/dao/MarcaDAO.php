<?php
#Classe DAO para o model de Marca

require_once(__DIR__ . "/../util/Connection.php");
require_once(__DIR__ . "/../model/Marca.php");

class MarcaDAO {

    private PDO $conexao;

    public function __construct() {
        $this->conexao = Connection::getConnection();
    }

    public function list() {
        $stm = $this->conexao->prepare("SELECT * FROM marcas ORDER BY nome");
        $stm->execute();

        $marcas = array();
        foreach ($stm->fetchAll() as $reg) {
            $marcas[] = (new Marca($reg['id']))
                            ->setNome($reg['nome'])
                            ->setPais($reg['pais']);
        }
        return $marcas;
    }
}
