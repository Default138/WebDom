<?php
#Página para excluir um veículo
require_once(__DIR__ . "/../login/verifica.php");
require_once(__DIR__ . "/../../controller/VeiculoController.php");

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int) $_GET['id'] : 0;

$veiculoCont = new VeiculoController();
if($veiculoCont->buscarPorId($id))
    $veiculoCont->excluirPorId($id);

//Redirecionar para a lista de veículos
header("location: listar.php");
