<?php
#Página para inserir um veículo (a gravação é feita via AJAX em api/salvar_veiculo.php)
require_once(__DIR__ . "/../login/verifica.php");

$veiculo = null;
$idMarca = 0;

include_once(__DIR__ . "/form.php");
