<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";
$res = $conn->query("SELECT * FROM cardapio");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Produtos</title>
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<header class="admin-header">
    <h2>Produtos</h2>
    <a href="painel.php">Voltar</a>
</header>

<div class="admin-container">

<a href="adicionar_produto.php" class="editar">
        ➕ Novo Produto
    </a>
    <br><br>

    <?php while($p = $res->fetch_assoc()): ?>
        <div class="produto">
            <strong><?= $p["nome"] ?></strong><br>
            R$ <?= number_format($p["preco"],2,",",".") ?><br><br>

            <a class="excluir"
               href="produto_excluir.php?id=<?= $p["id"] ?>"
               onclick="return confirm('Excluir produto?')">
               Excluir
            </a>
        </div>
    <?php endwhile; ?>

</div>

</body>
</html>
