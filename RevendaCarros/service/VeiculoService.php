<?php
#Classe service para Veiculo: regras de validação

require_once(__DIR__ . "/../model/Veiculo.php");

class VeiculoService {

    //Remove espaços e hífen e coloca em maiúsculas. Ex.: "abc-1d23" => "ABC1D23"
    public function normalizarPlaca(?string $placa): string {
        return strtoupper(preg_replace('/[\s\-]/', '', $placa ?? ""));
    }

    //Aceita placa antiga (ABC1234) e Mercosul (ABC1D23)
    public function placaValida(string $placa): bool {
        return preg_match('/^[A-Z]{3}[0-9][A-Z0-9][0-9]{2}$/', $placa) === 1;
    }

    //Valida o link de uma imagem: precisa ser http/https. Retorna a mensagem de erro ou null.
    public function validarUrlImagem(string $url): ?string {
        if(strlen($url) > 255)
            return "O link da imagem é muito longo (máximo de 255 caracteres).";

        $esquema = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if(! filter_var($url, FILTER_VALIDATE_URL) || ! in_array($esquema, ["http", "https"]))
            return "O link da imagem deve ser um endereço válido que comece com http:// ou https://.";

        return null;
    }

    public function validarDados(Veiculo $v) {
        $erros = array();

        //Placa
        if(! $v->getPlaca())
            $erros[] = "O campo [Placa] é obrigatório.";
        elseif(! $this->placaValida($v->getPlaca()))
            $erros[] = "A [Placa] deve estar no formato ABC1234 ou ABC1D23.";

        //Modelo
        if(! $v->getModelo() || ! $v->getModelo()->getId())
            $erros[] = "O campo [Modelo] é obrigatório.";

        //Ano
        $anoMax = (int) date("Y") + 1;
        if(! $v->getAno())
            $erros[] = "O campo [Ano] é obrigatório.";
        elseif($v->getAno() < 1950 || $v->getAno() > $anoMax)
            $erros[] = "O campo [Ano] deve estar entre 1950 e $anoMax.";

        //Cor
        if(! $v->getCor() || ! array_key_exists($v->getCor(), Veiculo::CORES))
            $erros[] = "O campo [Cor] é obrigatório.";

        //Quilometragem
        if($v->getKm() === null || $v->getKm() < 0)
            $erros[] = "O campo [Quilometragem] é obrigatório e não pode ser negativo.";

        //Preço
        if(! $v->getPreco() || $v->getPreco() <= 0)
            $erros[] = "O campo [Preço] deve ser maior que zero.";

        return $erros;
    }
}
