<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
?>
<?php
include "../config/db.php";
$produtos = $conn->query("SELECT * FROM cardapio ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Painel Admin - Açaíteria</title>
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<header class="admin-header">
    <h2>Painel Admin 🍇</h2>
  <a href="alterar_senha.php">Alterar senha</a> |
  <a href="logout.php">Sair</a>

</header>

<div class="admin-container">

<h3>➕ Cadastrar Produto</h3>

<form method="post" action="salvar.php" class="admin-form">
    <input type="text" name="nome" placeholder="Nome" required>
    <textarea name="descricao" placeholder="Descrição"></textarea>
    <input type="text" name="preco" placeholder="Preço (ex: 12.00)" required>
    <input type="text" name="imagem" placeholder="Imagem (ex: acai.jpg)">
    <button>Salvar Produto</button>
</form>

<hr style="margin:40px 0">

<h3>📋 Produtos Cadastrados</h3>

<?php while($p = $produtos->fetch_assoc()): ?>
<div class="produto">
    <strong><?= $p['nome'] ?></strong><br>
    <?= $p['descricao'] ?><br>
    R$ <?= number_format($p['preco'],2,",",".") ?><br><br>

    <a class="editar" href="editar.php?id=<?= $p['id'] ?>">✏️ Editar</a>
    <a class="excluir"
       href="excluir.php?id=<?= $p['id'] ?>"
       onclick="return confirm('Excluir produto?')">❌ Excluir</a>
</div>
<?php endwhile; ?>

</div>

</main>

</body>
</html>
