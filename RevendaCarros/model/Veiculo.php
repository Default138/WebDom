<?php
#Arquivo com a declaração da classe Veiculo

require_once(__DIR__ . "/../util/config.php");
require_once(__DIR__ . "/Modelo.php");

class Veiculo implements JsonSerializable {

    //Cores disponíveis => código hexadecimal usado para pintar o carro nos cards
    public const CORES = [
        "Branco"   => "#f4f4f5",
        "Preto"    => "#18181b",
        "Prata"    => "#c0c4cc",
        "Cinza"    => "#6b7280",
        "Vermelho" => "#dc2626",
        "Azul"     => "#2563eb",
        "Verde"    => "#16a34a",
        "Amarelo"  => "#facc15",
        "Laranja"  => "#f97316",
        "Marrom"   => "#92400e"
    ];

    private int $id;
    private ?string $placa;
    private ?int $ano;
    private ?string $cor;
    private ?int $km;
    private ?float $preco;
    private ?Modelo $modelo;
    //Link (http/https) da imagem OU nome do arquivo enviado (pasta arquivos)
    private ?string $imagem = null;

    public function __construct() {
        $this->id = 0;
        $this->placa = null;
        $this->ano = null;
        $this->cor = null;
        $this->km = null;
        $this->preco = null;
        $this->modelo = null;
    }

    //Verdadeiro se a imagem é um link; falso se é um arquivo salvo no servidor
    public function imagemEhLink(): bool {
        return $this->imagem !== null && preg_match('#^https?://#i', $this->imagem) === 1;
    }

    //Endereço que o navegador usa no <img>, ou null se não há imagem
    public function getImagemUrl(): ?string {
        if(! $this->imagem)
            return null;
        return $this->imagemEhLink() ? $this->imagem : URL_ARQUIVOS . "/" . rawurlencode($this->imagem);
    }

    public function getCorHex(): string {
        return self::CORES[$this->cor] ?? "#9ca3af";
    }

    public function getPrecoFormatado(): string {
        return "R$ " . number_format($this->preco ?? 0, 2, ",", ".");
    }

    public function getKmFormatado(): string {
        return number_format($this->km ?? 0, 0, ",", ".") . " km";
    }

    //Usado pela API (json_encode) para enviar o veículo ao JavaScript
    public function jsonSerialize(): array {
        return [
            "id" => $this->id,
            "placa" => $this->placa,
            "marca" => $this->modelo ? (string) $this->modelo->getMarca() : null,
            "pais" => $this->modelo && $this->modelo->getMarca() ? $this->modelo->getMarca()->getPais() : null,
            "modelo" => $this->modelo ? $this->modelo->getNome() : null,
            "categoria" => $this->modelo ? $this->modelo->getCategoria() : null,
            "ano" => $this->ano,
            "cor" => $this->cor,
            "corHex" => $this->getCorHex(),
            "imagemUrl" => $this->getImagemUrl(),
            "km" => $this->km,
            "kmFormatado" => $this->getKmFormatado(),
            "preco" => $this->preco,
            "precoFormatado" => $this->getPrecoFormatado()
        ];
    }

    //GETs e SETs
    public function getId(): int { return $this->id; }
    public function setId(int $id): self { $this->id = $id; return $this; }

    public function getPlaca(): ?string { return $this->placa; }
    public function setPlaca(?string $placa): self { $this->placa = $placa; return $this; }

    public function getAno(): ?int { return $this->ano; }
    public function setAno(?int $ano): self { $this->ano = $ano; return $this; }

    public function getCor(): ?string { return $this->cor; }
    public function setCor(?string $cor): self { $this->cor = $cor; return $this; }

    public function getKm(): ?int { return $this->km; }
    public function setKm(?int $km): self { $this->km = $km; return $this; }

    public function getPreco(): ?float { return $this->preco; }
    public function setPreco(?float $preco): self { $this->preco = $preco; return $this; }

    public function getImagem(): ?string { return $this->imagem; }
    public function setImagem(?string $imagem): self { $this->imagem = $imagem; return $this; }

    public function getModelo(): ?Modelo { return $this->modelo; }
    public function setModelo(?Modelo $modelo): self { $this->modelo = $modelo; return $this; }
}
