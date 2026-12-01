<?php 
require_once(__DIR__ . "/../util/config.php");

class ArquivoService {

    public function salvarArquivo(array $arquivo) {
        //Captura o nome e a extensão do arquivo
        $arquivoNome = explode('.', $arquivo['name']);
        $arquivoExtensao = $arquivoNome[count($arquivoNome)-1];
        
        //A partir da extensão, o ideal é gerar um nome único para o arquivo
        //Exemplo: pode-se concatenar um identificador único do tipo UUID
        $nomeUnico = uniqid('arquivo_');
        $nomeArquivoSalvar = $nomeUnico . "." . $arquivoExtensao;

        //Salva a foto no diretorio de arquivos
        if(move_uploaded_file($arquivo["tmp_name"], 
                            DIR_ARQUIVOS. "/" . $nomeArquivoSalvar)) { 
            //Se salvou, retorna o nome do arquivo
            return $nomeArquivoSalvar;
        }

        return null; //Não salvou, então retorna nulo
    }

    //Tipos de imagem aceitos (tipo real do arquivo => extensão) e tamanho máximo
    private const TIPOS_IMAGEM = [
        "image/jpeg" => "jpg",
        "image/png"  => "png",
        "image/webp" => "webp",
        "image/gif"  => "gif"
    ];
    private const TAMANHO_MAX_IMAGEM = 5 * 1024 * 1024; //5 MB

    //Salva uma imagem enviada pelo usuário, validando o arquivo.
    //Retorna [nomeDoArquivo, mensagemDeErro] - um dos dois é sempre null.
    //O tipo é detectado pelo CONTEÚDO do arquivo (não pelo nome), e a extensão
    //salva vem desse tipo. Assim ninguém consegue enviar um .php disfarçado.
    public function salvarImagem(array $arquivo): array {
        if($arquivo["error"] === UPLOAD_ERR_INI_SIZE || $arquivo["error"] === UPLOAD_ERR_FORM_SIZE
                || $arquivo["size"] > self::TAMANHO_MAX_IMAGEM)
            return [null, "A imagem é muito grande (máximo de 5 MB)."];

        if($arquivo["error"] !== UPLOAD_ERR_OK)
            return [null, "Não foi possível enviar a imagem. Tente novamente."];

        $tipo = (new finfo(FILEINFO_MIME_TYPE))->file($arquivo["tmp_name"]);
        if(! isset(self::TIPOS_IMAGEM[$tipo]))
            return [null, "O arquivo enviado não é uma imagem válida (use JPG, PNG, WEBP ou GIF)."];

        $nome = uniqid("veiculo_") . "." . self::TIPOS_IMAGEM[$tipo];
        if(! move_uploaded_file($arquivo["tmp_name"], DIR_ARQUIVOS . "/" . $nome))
            return [null, "Não foi possível salvar a imagem no servidor."];

        return [$nome, null];
    }

    public function removerArquivo($nomeArquivo) {
        $caminhoArquivo = DIR_ARQUIVOS . "/" . basename($nomeArquivo);

        if(file_exists($caminhoArquivo))
            unlink($caminhoArquivo);
    }

}