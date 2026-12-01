<?php
#API 2 - Validação da placa (GET, resposta em TEXTO)
#Entrada: placa e id (do veículo em edição, opcional)
#Saída: "OK" se a placa é válida e está livre; senão, a mensagem de erro

require_once(__DIR__ . "/../util/api_auth.php");
require_once(__DIR__ . "/../controller/VeiculoController.php");

$placa = $_GET["placa"] ?? "";
$id    = isset($_GET["id"]) && is_numeric($_GET["id"]) ? (int) $_GET["id"] : 0;

$erro = (new VeiculoController())->verificarPlaca($placa, $id);

header("Content-Type: text/plain; charset=utf-8");
echo $erro ?? "OK";
