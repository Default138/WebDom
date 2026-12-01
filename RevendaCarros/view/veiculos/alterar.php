<?php
#Página para alterar um veículo (a gravação é feita via AJAX em api/salvar_veiculo.php)
require_once(__DIR__ . "/../login/verifica.php");
require_once(__DIR__ . "/../../controller/VeiculoController.php");

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;

//Verificar se o veículo existe
$veiculo = (new VeiculoController())->buscarPorId($id);
if(! $veiculo) {
    header("location: listar.php");
    exit;
}

$idMarca = $veiculo->getModelo()->getMarca()->getId();

include_once(__DIR__ . "/form.php");
