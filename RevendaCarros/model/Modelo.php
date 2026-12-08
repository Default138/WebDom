<?php
#Arquivo com a declaração da classe Modelo (modelo de carro. Ex.: Corolla)

require_once(__DIR__ . "/Marca.php");

class Modelo implements JsonSerializable {

    public const CATEGORIAS = ["Hatch", "Sedan", "SUV", "Picape", "Esportivo"];

    //Limite de caracteres do nome do modelo digitado (a coluna no banco comporta até 50)
    public const NOME_MAX = 30;

    private ?int $id;
    private ?string $nome;
    private ?string $categoria;
    private ?Marca $marca;

    public function __construct($id = 0) {
        $this->id = $id;
        $this->nome = null;
        $this->categoria = null;
        $this->marca = null;
    }

    public function __toString() {
        return $this->nome ?? "";
    }

    public function jsonSerialize(): array {
        return [
            "id" => $this->id,
            "nome" => $this->nome,
            "categoria" => $this->categoria,
            "idMarca" => $this->marca ? $this->marca->getId() : null
        ];
    }

    //GETs e SETs
    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): self { $this->id = $id; return $this; }

    public function getNome(): ?string { return $this->nome; }
    public function setNome(?string $nome): self { $this->nome = $nome; return $this; }

    public function getCategoria(): ?string { return $this->categoria; }
    public function setCategoria(?string $categoria): self { $this->categoria = $categoria; return $this; }

    public function getMarca(): ?Marca { return $this->marca; }
    public function setMarca(?Marca $marca): self { $this->marca = $marca; return $this; }
}