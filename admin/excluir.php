<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

if (!isset($_GET['id'])) {
    die("ID não recebido");
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM cardapio WHERE id = $id";

if ($conn->query($sql)) {
    header("Location: index.php");
    exit;
} else {
    die("Erro ao excluir: " . $conn->error);
}
