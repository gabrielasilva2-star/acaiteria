<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $atual = md5($_POST["senha_atual"]);
    $nova  = md5($_POST["nova_senha"]);

    $usuario = $_SESSION["admin"];
    $check = $conn->query("SELECT * FROM admins WHERE usuario='$usuario' AND senha='$atual'");

    if ($check->num_rows === 1) {
        $conn->query("UPDATE admins SET senha='$nova' WHERE usuario='$usuario'");
        $msg = "Senha alterada com sucesso!";
    } else {
        $erro = "Senha atual incorreta";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Alterar Senha</title>
<link rel="stylesheet" href="admin.css">
</head>
<body>

<header class="admin-header">
    <h2>Alterar Senha</h2>
    <a href="painel.php">Voltar</a>
</header>

<div class="admin-container">
<form method="post" class="admin-form">
    <input type="password" name="senha_atual" placeholder="Senha atual" required>
    <input type="password" name="nova_senha" placeholder="Nova senha" required>
    <button>Alterar</button>

    <?php if(isset($msg)) echo "<p style='color:green'>$msg</p>"; ?>
    <?php if(isset($erro)) echo "<p style='color:red'>$erro</p>"; ?>
</form>
</div>

</body>
</html>
