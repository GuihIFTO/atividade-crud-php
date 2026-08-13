<?php

class Database
{
    private $host = "localhost";
    private $banco = "crud_produtos";
    private $usuario = "root";
    private $senha = "";

    public function conectar()
    {
        try {
            $conexao = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->banco . ";charset=utf8mb4",
                $this->usuario,
                $this->senha
            );

            $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            return $conexao;
        } catch (PDOException $erro) {
            die("Erro na conexão: " . $erro->getMessage());
        }
    }
}
