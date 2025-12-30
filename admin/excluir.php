<?php
session_start();
if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

include "../config/db.php";

$id = intval($_GET["id"]);
$conn->query("DELETE FROM cardapio WHERE id=$id");

header("Location: produtos.php");
exit;
