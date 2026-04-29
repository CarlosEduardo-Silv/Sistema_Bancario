<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$conn = new mysqli("localhost", "root", "", "sistema_bancario", 3307);

$usuario_id = 1;
$valor = $_POST['valor'];
$tipo = $_POST['tipo'];

// pega saldo atual
$sql = "SELECT saldo FROM contas WHERE usuario_id = $usuario_id";
$result = $conn->query($sql);
$dados = $result->fetch_assoc();
$saldo = $dados['saldo'];

if ($tipo == "deposito") {
    $novo_saldo = $saldo + $valor;
} else {
    if ($valor > $saldo) {
        die("Saldo insuficiente!");
    }
    $novo_saldo = $saldo - $valor;
}

// atualiza saldo
$conn->query("UPDATE contas SET saldo = $novo_saldo WHERE usuario_id = $usuario_id");

// registra transação
$conn->query("INSERT INTO transacoes (usuario_id, tipo, valor)
VALUES ($usuario_id, '$tipo', $valor)");

header("Location: dashboard.php");
