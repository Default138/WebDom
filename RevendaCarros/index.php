<?php
require_once(__DIR__ . "/util/config.php");
require_once(__DIR__ . "/view/login/verifica.php");
require_once(__DIR__ . "/controller/VeiculoController.php");
require_once(__DIR__ . "/util/Visual.php");

//Dados para o painel da home
$veiculos = (new VeiculoController())->listar();
$total = count($veiculos);
$estoque = array_sum(array_map(fn($v) => $v->getPreco(), $veiculos));
$media = $total > 0 ? $estoque / $total : 0;
$marcas = count(array_unique(array_map(fn($v) => $v->getModelo()->getMarca()->getId(), $veiculos)));
$ultimos = array_slice($veiculos, 0, 3);

function reais(float $valor): string {
    return "R$ " . number_format($valor, 2, ",", ".");
}

require_once(__DIR__ . "/view/include/header.php");
require_once(__DIR__ . "/view/include/menu.php");
?>

<section class="hero mb-4">
    <div class="position-relative" style="z-index: 2;">
        <h1>Encontre o carro<br>dos seus <span>sonhos</span>.</h1>
        <p class="mt-3 mb-4">Gerencie o estoque da AutoFoz: cadastre veículos, consulte a ficha
            completa de cada um e mantenha tudo organizado em um só lugar.</p>
        <a href="<?= BASE_URL ?>/view/veiculos/listar.php" class="btn btn-accent me-2">
            <i class="bi bi-grid-3x3-gap-fill"></i> Ver estoque</a>
        <a href="<?= BASE_URL ?>/view/veiculos/inserir.php" class="btn btn-ghost">
            <i class="bi bi-plus-lg"></i> Novo veículo</a>
    </div>
    <div class="hero-car"><?= svgCarro() ?></div>
</section>

<div class="row g-3 mb-5">
    <div class="col-6 col-lg-3">
        <div class="stat"><div class="stat-icone"><i class="bi bi-car-front"></i></div>
            <div><div class="stat-valor"><?= $total ?></div><div class="stat-rotulo">Veículos em estoque</div></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat"><div class="stat-icone"><i class="bi bi-tags"></i></div>
            <div><div class="stat-valor"><?= $marcas ?></div><div class="stat-rotulo">Marcas</div></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat"><div class="stat-icone"><i class="bi bi-cash-coin"></i></div>
            <div><div class="stat-valor"><?= h(reais($media)) ?></div><div class="stat-rotulo">Preço médio</div></div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat"><div class="stat-icone"><i class="bi bi-safe"></i></div>
            <div><div class="stat-valor"><?= h(reais($estoque)) ?></div><div class="stat-rotulo">Valor do estoque</div></div></div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-end mb-3">
    <div>
        <h3 class="secao-titulo mb-0">Últimos cadastrados</h3>
        <div class="secao-sub">Os veículos que chegaram há pouco na loja</div>
    </div>
    <a href="<?= BASE_URL ?>/view/veiculos/listar.php" class="text-decoration-none fw-semibold">
        Ver todos <i class="bi bi-arrow-right"></i></a>
</div>

<div class="row g-4">
    <?php foreach($ultimos as $v) echo cardVeiculo($v, false); ?>
</div>

<?php
require_once(__DIR__ . "/view/include/footer.php");
?>
