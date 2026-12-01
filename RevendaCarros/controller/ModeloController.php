<?php
#Classe Controller para o model de Modelo

require_once(__DIR__ . "/../dao/ModeloDAO.php");

class ModeloController {

    public function listarPorMarca(int $idMarca) {
        return (new ModeloDAO())->listByMarca($idMarca);
    }
}
