<?php
session_start();

$conn = new mysqli("localhost", "root", "", "sistema_bancario", 3307);

$usuario_id = 1; // depois vamos pegar da sessão

$sql = "SELECT saldo FROM contas WHERE usuario_id = $usuario_id";
$result = $conn->query($sql);

$dados = $result->fetch_assoc();

echo "Seu saldo: R$ " . $dados['saldo'];
?>
