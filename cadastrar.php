<?php

require_once __DIR__ . "/config/Database.php";
require_once __DIR__ . "/models/Produto.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $preco = str_replace(",", ".", $_POST["preco"] ?? "");

    if ($nome === "" || !is_numeric($preco) || $preco < 0) {
        $mensagem = "Preencha os dados corretamente.";
    } else {
        $database = new Database();
        $produto = new Produto($database->conectar());
        $produto->setNome($nome);
        $produto->setPreco($preco);

        if ($produto->cadastrar()) {
            header("Location: index.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar produto</title>
</head>
<body>
    <h1>Cadastrar produto</h1>

    <?php if ($mensagem !== ""): ?>
        <p><?= htmlspecialchars($mensagem) ?></p>
    <?php endif; ?>

    <form method="post">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required>

        <br><br>

        <label for="preco">Preço:</label>
        <input type="number" id="preco" name="preco" min="0" step="0.01" required>

        <br><br>

        <button type="submit">Salvar</button>
        <a href="index.php">Voltar</a>
    </form>
</body>
</html>
