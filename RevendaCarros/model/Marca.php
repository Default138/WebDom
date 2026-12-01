<?php
#Arquivo com a declaração da classe Marca

class Marca implements JsonSerializable {

    private ?int $id;
    private ?string $nome;
    private ?string $pais;

    public function __construct($id = 0) {
        $this->id = $id;
        $this->nome = null;
        $this->pais = null;
    }

    public function __toString() {
        return $this->nome ?? "";
    }

    public function jsonSerialize(): array {
        return ["id" => $this->id, "nome" => $this->nome, "pais" => $this->pais];
    }

    //GETs e SETs
    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): self { $this->id = $id; return $this; }

    public function getNome(): ?string { return $this->nome; }
    public function setNome(?string $nome): self { $this->nome = $nome; return $this; }

    public function getPais(): ?string { return $this->pais; }
    public function setPais(?string $pais): self { $this->pais = $pais; return $this; }
}
