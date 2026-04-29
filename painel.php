<?php
$conn = new mysqli("localhost", "root", "", "banco");

$result = $conn->query("SELECT * FROM contas");

echo "<h2>Contas</h2>";

while($row = $result->fetch_assoc()) {
    echo "Conta: " . $row['id'] . " | Saldo: R$ " . $row['saldo'] . "<br>";
}
?>

<h3>Fazer PIX</h3>

<form action="pix.php" method="POST">
    Origem: <input name="origem"><br>
    Destino: <input name="destino"><br>
    Valor: <input name="valor"><br>
    <button>Enviar</button>
</form>
