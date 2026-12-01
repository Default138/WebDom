<?php
#API 3 - Ficha do veículo para exibir no card (GET, resposta em JSON)
#Entrada: id  |  Saída: dados do veículo

require_once(__DIR__ . "/../util/api_auth.php");
require_once(__DIR__ . "/../controller/VeiculoController.php");

$id = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int) $_GET["id"] : 0;

$veiculo = (new VeiculoController())->buscarPorId($id);

header("Content-Type: application/json; charset=utf-8");
if(! $veiculo) {
    http_response_code(404);
    echo json_encode(["erro" => "Veículo não encontrado."], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode($veiculo, JSON_UNESCAPED_UNICODE);
