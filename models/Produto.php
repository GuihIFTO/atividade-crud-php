<?php

class Produto
{
    private $id;
    private $nome;
    private $preco;
    private $conexao;

    public function __construct($conexao)
    {
        $this->conexao = $conexao;
    }

    public function getId()
    {
        return $this->id;
    }

    public function setId($id)
    {
        $this->id = $id;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function getPreco()
    {
        return $this->preco;
    }

    public function setPreco($preco)
    {
        $this->preco = $preco;
    }

    public function cadastrar()
    {
        $sql = "INSERT INTO produtos (nome, preco) VALUES (:nome, :preco)";
        $comando = $this->conexao->prepare($sql);
        $comando->bindValue(":nome", $this->nome);
        $comando->bindValue(":preco", $this->preco);

        return $comando->execute();
    }

    public function listar()
    {
        $sql = "SELECT * FROM produtos ORDER BY id DESC";
        $comando = $this->conexao->query($sql);

        return $comando->fetchAll();
    }

    public function buscarPorId($id)
    {
        $sql = "SELECT * FROM produtos WHERE id = :id";
        $comando = $this->conexao->prepare($sql);
        $comando->bindValue(":id", $id, PDO::PARAM_INT);
        $comando->execute();

        return $comando->fetch();
    }

    public function atualizar()
    {
        $sql = "UPDATE produtos SET nome = :nome, preco = :preco WHERE id = :id";
        $comando = $this->conexao->prepare($sql);
        $comando->bindValue(":nome", $this->nome);
        $comando->bindValue(":preco", $this->preco);
        $comando->bindValue(":id", $this->id, PDO::PARAM_INT);

        return $comando->execute();
    }

    public function deletar()
    {
        $sql = "DELETE FROM produtos WHERE id = :id";
        $comando = $this->conexao->prepare($sql);
        $comando->bindValue(":id", $this->id, PDO::PARAM_INT);

        return $comando->execute();
    }
}
