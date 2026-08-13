<?php

require_once __DIR__ . "/config/Database.php";
require_once __DIR__ . "/models/Produto.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    die("ID inválido.");
}

$database = new Database();
$produto = new Produto($database->conectar());
$produto->setId($id);
$produto->deletar();

header("Location: index.php");
exit;
