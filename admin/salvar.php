<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$preco = $_POST['preco'];
$imagem = $_POST['imagem'];

$conn->query("INSERT INTO cardapio (nome, descricao, preco, imagem)
              VALUES ('$nome', '$descricao', '$preco', '$imagem')");

header("Location: index.php");
