<?php
#API 1 - Carrega as opções do select de modelos (GET, resposta em JSON)
#Entrada: id_marca  |  Saída: lista de modelos da marca

require_once(__DIR__ . "/../util/api_auth.php");
require_once(__DIR__ . "/../controller/ModeloController.php");

$idMarca = isset($_GET["id_marca"]) && is_numeric($_GET["id_marca"])
                ? (int) $_GET["id_marca"] : 0;

$modelos = (new ModeloController())->listarPorMarca($idMarca);

header("Content-Type: application/json; charset=utf-8");
echo json_encode($modelos, JSON_UNESCAPED_UNICODE);
