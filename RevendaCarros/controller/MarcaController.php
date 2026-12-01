<?php
#Classe Controller para o model de Marca

require_once(__DIR__ . "/../dao/MarcaDAO.php");

class MarcaController {

    public function listar() {
        return (new MarcaDAO())->list();
    }
}
