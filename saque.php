<?php
session_start();
include('../config/conexao.php');

$usuario_id = $_SESSION['usuario_id'];

if ($_POST) {
    $valor = $_POST['valor'];

    $conn->query("UPDATE contas SET saldo = saldo - $valor WHERE usuario_id = $usuario_id");

    header("Location: dashboard.php");
    exit;
}
?>

<form method="POST">
    <input type="number" name="valor" placeholder="Valor">
    <button>Sacar</button>
</form>
