<?php
$conn = new mysqli("localhost", "root", "", "banco");

$origem = $_POST['origem'];
$destino = $_POST['destino'];
$valor = $_POST['valor'];

$conn->query("
INSERT INTO transacoes (tipo, valor, taxa, data, conta_origem, conta_destino)
VALUES ('pix', $valor, 1.00, NOW(), $origem, $destino)
");

echo "PIX enviado!";
?>
