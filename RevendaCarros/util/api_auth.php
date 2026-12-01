<?php
#Garante que só usuários logados acessem as APIs (retorna 401 em vez de redirecionar)

require_once(__DIR__ . "/../controller/LoginController.php");

$loginContApi = new LoginController();
if(! $loginContApi->usuarioEstaLogado()) {
    http_response_code(401);
    echo "Sessão expirada. Faça login novamente.";
    exit;
}
