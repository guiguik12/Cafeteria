<?php

class CafeDaManha
{
    private string $nome;
    private float $preco;
    private string $descricao;

    public function __construct(string $nome, float $preco, string $descricao)
    {
        $this->nome = $nome;
        $this->preco = $preco;
        $this->descricao = $descricao;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getPreco(): float
    {
        return $this->preco;
    }

    public function getPrecoFormatado(): string
    {
        return number_format($this->preco, 2, ',', '.');
    }

    public function getDescricao(): string
    {
        return $this->descricao;
    }
}
