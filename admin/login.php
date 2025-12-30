<?php
session_start();
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST["usuario"];
    $senha   = md5($_POST["senha"]);

    $sql = "SELECT * FROM admins WHERE usuario='$usuario' AND senha='$senha'";
    $res = $conn->query($sql);

    if ($res->num_rows === 1) {
        $_SESSION["admin"] = $usuario;
        header("Location: painel.php");
        exit;
    } else {
        $erro = "Usuário ou senha inválidos";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="admin-container">
<h2>Login Admin</h2>

<?php if(isset($erro)) echo "<p style='color:red'>$erro</p>"; ?>

<form method="post" class="admin-form">
    <input type="text" name="usuario" placeholder="Usuário" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button>Entrar</button>
</form>
</div>

</body>
</html>
