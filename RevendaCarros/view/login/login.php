<?php
#Página com o formulário de login

require_once(__DIR__ . "/../../controller/LoginController.php");
require_once(__DIR__ . "/../../util/Visual.php");

$msgErro = "";
$login = "";
$senha = "";

//Rotina para logar
if(isset($_POST['login'])) {
    $login = trim($_POST['login']) ? trim($_POST['login']) : NULL;
    $senha = trim($_POST['senha']) ? trim($_POST['senha']) : NULL;

    //Proceder o login
    $loginCont = new LoginController();
    $erros = $loginCont->logar($login, $senha);

    if(! $erros) {
        //Deu certo o login
        header("location: ../../index.php");
        exit;

    } else {
        $msgErro = implode("<br>", $erros);
    }

}

//Inclusão do HTML do header
include_once(__DIR__ . "/../include/header.php");
?>

<div class="login-page">
    <div class="login-box">
        <?= svgCarro() ?>
        <h3 class="text-center fw-bold mb-1">Auto<span style="color: var(--accent)">Foz</span></h3>
        <p class="text-center text-secondary mb-4">Entre para gerenciar o estoque</p>

        <?php if ($msgErro): ?>
            <div id="msgErro" class="alert alert-danger"><?= $msgErro ?></div>
        <?php endif; ?>

        <form name="frmLogin" method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold" for="txtLogin">Login</label>
                <input class="form-control form-control-lg" type="text" id="txtLogin"
                    name="login" maxlength="15" value="<?= h($login) ?>" autofocus />
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" for="txtSenha">Senha</label>
                <input class="form-control form-control-lg" type="password" id="txtSenha"
                    name="senha" maxlength="15" value="<?= h($senha) ?>" />
            </div>

            <button type="submit" class="btn btn-accent w-100 btn-lg">Entrar</button>
        </form>
    </div>
</div>

</body>
</html>
