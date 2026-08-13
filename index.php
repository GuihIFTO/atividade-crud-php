<?php

require_once __DIR__ . "/config/Database.php";
require_once __DIR__ . "/models/Produto.php";

$database = new Database();
$produto = new Produto($database->conectar());
$produtos = $produto->listar();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos</title>
</head>
<body>
    <h1>Lista de produtos</h1>

    <p><a href="cadastrar.php">Cadastrar produto</a></p>

    <?php if (empty($produtos)): ?>
        <p>Nenhum produto cadastrado.</p>
    <?php else: ?>
        <table border="1" cellpadding="8">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($produtos as $item): ?>
                <tr>
                    <td><?= (int) $item["id"] ?></td>
                    <td><?= htmlspecialchars($item["nome"]) ?></td>
                    <td>R$ <?= number_format($item["preco"], 2, ",", ".") ?></td>
                    <td>
                        <a href="editar.php?id=<?= (int) $item["id"] ?>">Editar</a>

                        <form action="excluir.php" method="post" style="display: inline;">
                            <input type="hidden" name="id" value="<?= (int) $item["id"] ?>">
                            <button type="submit" onclick="return confirm('Deseja excluir este produto?')">
                                Excluir
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>
</html>
