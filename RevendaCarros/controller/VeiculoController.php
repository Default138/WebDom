<?php
#Classe Controller para o model de Veiculo

require_once(__DIR__ . "/../dao/VeiculoDAO.php");
require_once(__DIR__ . "/../dao/ModeloDAO.php");
require_once(__DIR__ . "/../model/Veiculo.php");
require_once(__DIR__ . "/../service/VeiculoService.php");
require_once(__DIR__ . "/../service/ArquivoService.php");

class VeiculoController {

    private VeiculoDAO $veiculoDAO;
    private ModeloDAO $modeloDAO;
    private VeiculoService $veiculoService;
    private ArquivoService $arquivoService;

    public function __construct() {
        $this->veiculoDAO = new VeiculoDAO();
        $this->modeloDAO = new ModeloDAO();
        $this->veiculoService = new VeiculoService();
        $this->arquivoService = new ArquivoService();
    }

    public function listar() {
        return $this->veiculoDAO->list();
    }

    public function buscarPorId(int $id) {
        return $this->veiculoDAO->findById($id);
    }

    //Verifica a placa e devolve uma mensagem de erro, ou null se estiver tudo certo.
    //$idIgnorar = ID do veículo que está sendo editado (para não acusar a própria placa)
    public function verificarPlaca(?string $placa, int $idIgnorar = 0) {
        $placa = $this->veiculoService->normalizarPlaca($placa);

        if($placa === "")
            return "Informe a placa.";
        if(! $this->veiculoService->placaValida($placa))
            return "Formato inválido. Use ABC1234 ou ABC1D23.";

        $existente = $this->veiculoDAO->findByPlaca($placa);
        if($existente && $existente->getId() != $idIgnorar)
            return "Placa já cadastrada para um " . $existente->getModelo()->getMarca() .
                   " " . $existente->getModelo() . ".";

        return null;
    }

    //Salva (id = 0) ou atualiza (id > 0). Retorna o array de erros (vazio = sucesso)
    //O modelo chega como TEXTO digitado (nome + categoria + marca dentro do objeto Modelo).
    //Imagem do veículo (opcional), por ordem de prioridade:
    //  1) $arquivoImagem = arquivo enviado do computador ($_FILES)
    //  2) $urlImagem     = link da imagem
    //  3) $removerImagem = apaga a imagem atual
    //  4) nenhum dos três: mantém a imagem que o veículo já tinha
    public function gravar(Veiculo $veiculo, ?array $arquivoImagem = null,
                           ?string $urlImagem = null, bool $removerImagem = false) {
        $veiculo->setPlaca($this->veiculoService->normalizarPlaca($veiculo->getPlaca()));

        //Nome do modelo digitado: tira espaços sobrando antes de validar
        if($veiculo->getModelo()) {
            $veiculo->getModelo()->setNome(
                $this->veiculoService->normalizarNomeModelo($veiculo->getModelo()->getNome()));
        }

        //Imagem que já está salva no banco (ao editar)
        $imagemAtual = null;
        if($veiculo->getId() > 0) {
            $existente = $this->veiculoDAO->findById($veiculo->getId());
            $imagemAtual = $existente ? $existente->getImagem() : null;
        }

        $temArquivo = $arquivoImagem && $arquivoImagem["error"] !== UPLOAD_ERR_NO_FILE;
        $urlImagem = trim($urlImagem ?? "");

        //Validações dos dados (antes de salvar qualquer arquivo no disco)
        $erros = $this->veiculoService->validarDados($veiculo);
        if(! $temArquivo && $urlImagem !== "") {
            $erroUrl = $this->veiculoService->validarUrlImagem($urlImagem);
            if($erroUrl)
                $erros[] = $erroUrl;
        }
        if(! empty($erros))
            return $erros;

        $erroPlaca = $this->verificarPlaca($veiculo->getPlaca(), $veiculo->getId());
        if($erroPlaca)
            return array($erroPlaca);

        //Modelo digitado: reaproveita o modelo já cadastrado (mesma marca, nome e categoria)
        //ou cadastra um novo. Assim o veículo continua ligado a um modelo pelo id_modelo.
        $modelo = $veiculo->getModelo();
        $modeloExistente = $this->modeloDAO->find(
            $modelo->getNome(), $modelo->getMarca()->getId(), $modelo->getCategoria());
        if($modeloExistente) {
            $veiculo->setModelo($modeloExistente);
        } else {
            $erroModelo = $this->modeloDAO->save($modelo);
            if($erroModelo)
                return array($erroModelo);
        }

        //Define a imagem final do veículo
        $novoArquivo = null; //nome do arquivo salvo agora (para apagar se o banco falhar)
        if($temArquivo) {
            [$novoArquivo, $erroArquivo] = $this->arquivoService->salvarImagem($arquivoImagem);
            if($erroArquivo)
                return array($erroArquivo);
            $veiculo->setImagem($novoArquivo);
        } elseif($urlImagem !== "") {
            $veiculo->setImagem($urlImagem);
        } elseif($removerImagem) {
            $veiculo->setImagem(null);
        } else {
            $veiculo->setImagem($imagemAtual);
        }

        $erroBanco = $veiculo->getId() > 0
                        ? $this->veiculoDAO->update($veiculo)
                        : $this->veiculoDAO->save($veiculo);

        if($erroBanco) {
            if($novoArquivo)
                $this->arquivoService->removerArquivo($novoArquivo);
            return array($erroBanco);
        }

        //Se a imagem mudou e a antiga era um arquivo local, apaga o arquivo antigo
        if($imagemAtual && $imagemAtual !== $veiculo->getImagem())
            $this->removerArquivoLocal($imagemAtual);

        return array();
    }

    public function excluirPorId(int $id) {
        $veiculo = $this->veiculoDAO->findById($id);

        $erroBanco = $this->veiculoDAO->deleteById($id);
        if($erroBanco)
            return array($erroBanco);

        //Apaga o arquivo de imagem do servidor (se não for um link)
        if($veiculo && $veiculo->getImagem())
            $this->removerArquivoLocal($veiculo->getImagem());

        return array();
    }

    //Remove do disco a imagem, apenas se ela for um arquivo salvo no servidor
    private function removerArquivoLocal(string $imagem) {
        if(! preg_match('#^https?://#i', $imagem))
            $this->arquivoService->removerArquivo($imagem);
    }
}