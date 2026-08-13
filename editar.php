<?php

require_once __DIR__ . "/config/Database.php";
require_once __DIR__ . "/models/Produto.php";

$database = new Database();
$produto = new Produto($database->conectar());

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
    $nome = trim($_POST["nome"] ?? "");
    $preco = str_replace(",", ".", $_POST["preco"] ?? "");

    if (!$id || $nome === "" || !is_numeric($preco) || $preco < 0) {
        die("Dados inválidos.");
    }

    $produto->setId($id);
    $produto->setNome($nome);
    $produto->setPreco($preco);
    $produto->atualizar();

    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID inválido.");
}

$dados = $produto->buscarPorId($id);

if (!$dados) {
    die("Produto não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar produto</title>
</head>
<body>
    <h1>Editar produto</h1>

    <form method="post">
        <input type="hidden" name="id" value="<?= (int) $dados["id"] ?>">

        <label for="nome">Nome:</label>
        <input
            type="text"
            id="nome"
            name="nome"
            value="<?= htmlspecialchars($dados["nome"]) ?>"
            required
        >

        <br><br>

        <label for="preco">Preço:</label>
        <input
            type="number"
            id="preco"
            name="preco"
            min="0"
            step="0.01"
            value="<?= htmlspecialchars($dados["preco"]) ?>"
            required
        >

        <br><br>

        <button type="submit">Atualizar</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>
