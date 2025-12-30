<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

include __DIR__ . "/../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $preco = $_POST["preco"];

    $conn->query("INSERT INTO cardapio (nome, preco) VALUES ('$nome', '$preco')");
    header("Location: produtos.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Novo Produto</title>
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<header class="admin-header">
    <h2>Novo Produto</h2>
    <a href="produtos.php">Voltar</a>
</header>

<div class="admin-container">
<form method="post" class="admin-form">
    <input type="text" name="nome" placeholder="Nome do produto" required>
    <input type="number" step="0.01" name="preco" placeholder="Preço" required>
    <button>Salvar</button>
</form>
</div>

</body>
</html>
