<?php
#API 4 - Salvar veículo no banco (POST, resposta em TEXTO)
#id = 0 insere, id > 0 altera. Resposta vazia = sucesso; senão, as mensagens de erro (uma por linha)
#Os dados chegam como multipart/form-data (FormData), pois podem incluir o arquivo da imagem

require_once(__DIR__ . "/../util/api_auth.php");
require_once(__DIR__ . "/../model/Veiculo.php");
require_once(__DIR__ . "/../controller/VeiculoController.php");

//Converte para número ou null (campo vazio/inválido)
function numeroOuNulo($valor) {
    return isset($valor) && is_numeric($valor) ? $valor + 0 : null;
}

$veiculo = new Veiculo();
$veiculo->setId((int) numeroOuNulo($_POST["id"] ?? 0))
        ->setPlaca($_POST["placa"] ?? null)
        ->setAno(numeroOuNulo($_POST["ano"] ?? null) !== null ? (int) $_POST["ano"] : null)
        ->setCor($_POST["cor"] ?? null)
        ->setKm(numeroOuNulo($_POST["km"] ?? null) !== null ? (int) $_POST["km"] : null)
        ->setPreco(numeroOuNulo($_POST["preco"] ?? null) !== null ? (float) $_POST["preco"] : null);

$idModelo = numeroOuNulo($_POST["modelo"] ?? null);
if($idModelo > 0)
    $veiculo->setModelo(new Modelo((int) $idModelo));

//Imagem opcional: arquivo enviado (campo "foto"), link (campo "imagem_url") ou remoção
$erros = (new VeiculoController())->gravar(
    $veiculo,
    $_FILES["foto"] ?? null,
    $_POST["imagem_url"] ?? "",
    isset($_POST["remover_imagem"])
);

header("Content-Type: text/plain; charset=utf-8");
echo implode("\n", $erros);
