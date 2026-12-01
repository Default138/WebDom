<?php
require_once(__DIR__ . "/../../util/config.php");
require_once(__DIR__ . "/../../controller/LoginController.php");

$loginCont = new LoginController();
$nomeUsuario = $loginCont->getNomeUsuarioLogado();
?>

<nav class="navbar navbar-expand-md navbar-dark navbar-rev px-3">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">
            <i class="bi bi-car-front-fill"></i> AutoFoz
        </a>

        <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#navSite">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navSite">
            <ul class="navbar-nav ms-auto align-items-md-center">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/view/veiculos/listar.php">Veículos</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#"
                        id="navDropDown2" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> <?= htmlspecialchars($nomeUsuario ?? "") ?></a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="<?= BASE_URL ?>/view/perfil/perfil.php">
                            Perfil</a>
                        <a class="dropdown-item" href="<?= BASE_URL ?>/view/login/sair.php">
                            Sair</a>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Conteúdo da página (fechado no footer.php) -->
<main class="container py-4">
