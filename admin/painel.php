<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Painel Administrativo</title>
<link rel="stylesheet" href="../css/admin.css">
</head>
<body>

<header class="admin-header">
    <h2>Painel Administrativo</h2>
    <a href="logout.php">Sair</a>
</header>

<div class="admin-container">

    <div class="produto">
        <strong>📋 Gerenciar Cardápio</strong><br>
        <a href="produtos.php" class="editar">Acessar</a>
    </div>

    <div class="produto">
        <strong>🔒 Alterar Senha</strong><br>
        <a href="alterar_senha.php" class="editar">Alterar</a>
    </div>

</div>

</body>
</html>
