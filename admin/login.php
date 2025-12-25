<?php
session_start();
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = md5($_POST['senha']);

    $sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
    $res = $conn->query($sql);

    if ($res->num_rows == 1) {
        $_SESSION['admin'] = true;
        header("Location: index.php");
        exit;
    } else {
        $erro = "Email ou senha inválidos";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Login Admin</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h2 style="padding:20px">Login do Admin</h2>

<form method="post" style="padding:20px; max-width:300px">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="senha" placeholder="Senha" required><br><br>
    <button class="btn">Entrar</button>
    <?php if(isset($erro)) echo "<p style='color:red'>$erro</p>"; ?>
</form>

</body>
</html>

