<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$id = (int) $_GET['id'];

// buscar dados
$sql = $conn->query("SELECT * FROM cardapio WHERE id = $id");
$produto = $sql->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $preco = $_POST["preco"];
    $imagem = $_POST["imagem"];

    $update = "UPDATE cardapio 
               SET nome='$nome', descricao='$descricao', preco='$preco', imagem='$imagem'
               WHERE id = $id";

    $conn->query($update);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Produto</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h2 style="padding:20px">Editar Produto</h2>

<form method="post" style="padding:20px; max-width:400px">
    <input type="text" name="nome" value="<?= $produto['nome'] ?>" required><br><br>
    <textarea name="descricao"><?= $produto['descricao'] ?></textarea><br><br>
    <input type="text" name="preco" value="<?= $produto['preco'] ?>" required><br><br>
    <input type="text" name="imagem" value="<?= $produto['imagem'] ?>"><br><br>
    <button class="btn">Atualizar</button>
</form>

</body>
</html>
