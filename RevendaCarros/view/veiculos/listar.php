<?php
require_once(__DIR__ . "/../../controller/VeiculoController.php");
require_once(__DIR__ . "/../../controller/MarcaController.php");
require_once(__DIR__ . "/../../util/Visual.php");

//Inclui a página que valida se o usuário está logado
require_once(__DIR__ . "/../login/verifica.php");

require_once(__DIR__ . "/../include/header.php");
require_once(__DIR__ . "/../include/menu.php");

$veiculos = (new VeiculoController())->listar();
$marcas = (new MarcaController())->listar();
?>

<span id="confUrlBase" data-url-base="<?= BASE_URL ?>"></span>

<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-3">
    <div>
        <h2 class="secao-titulo mb-0">Estoque de veículos</h2>
        <div class="secao-sub"><span id="spnQtd"><?= count($veiculos) ?></span> veículo(s) encontrado(s)</div>
    </div>
    <a href="inserir.php" class="btn btn-accent"><i class="bi bi-plus-lg"></i> Novo veículo</a>
</div>

<div class="filtros mb-4">
    <div class="row g-2">
        <div class="col-12 col-md-7">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="search" id="txtBusca" class="form-control border-start-0"
                    placeholder="Buscar por modelo, marca, placa ou cor..." />
            </div>
        </div>
        <div class="col-12 col-md-5">
            <select id="selFiltroMarca" class="form-select">
                <option value="0">Todas as marcas</option>
                <?php foreach($marcas as $m): ?>
                    <option value="<?= $m->getId() ?>"><?= h($m) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>

<?php if (empty($veiculos)): ?>
    <div class="alert alert-light border text-center py-5">
        Nenhum veículo cadastrado ainda. <a href="inserir.php">Cadastre o primeiro!</a>
    </div>
<?php endif; ?>

<div class="row g-4" id="gridCarros">
    <?php foreach($veiculos as $v) echo cardVeiculo($v); ?>
</div>

<div id="divSemResultado" class="alert alert-light border text-center py-5" style="display: none;">
    Nenhum veículo encontrado com esses filtros.
</div>

<!-- Modelo do desenho do carro (clonado pelo JavaScript na ficha) -->
<template id="tplCarro"><?= svgCarro() ?></template>

<!-- Modal da ficha do veículo (preenchido via AJAX) -->
<div class="modal fade modal-ficha" id="modalFicha" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" id="fichaConteudo"></div>
    </div>
</div>

<script src="<?= BASE_URL ?>/js/veiculos_listar.js"></script>

<?php
require_once(__DIR__ . "/../include/footer.php");
?>
