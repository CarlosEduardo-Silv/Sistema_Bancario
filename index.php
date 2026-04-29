<?php
$conn = new mysqli("localhost", "root", "", "sistema_bancario", 3307);

$usuario_id = 1;

// pegar saldo
$sql = "SELECT saldo FROM contas WHERE usuario_id = $usuario_id";
$result = $conn->query($sql);
$dados = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Banco</title>

<style>
body {
    font-family: Arial;
    background: #0f172a;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* CARD */
.container {
    background: #1e293b;
    padding: 30px;
    border-radius: 15px;
    width: 320px;
    box-shadow: 0 0 20px rgba(0,0,0,0.5);
}

/* SALDO */
.saldo {
    font-size: 24px;
    margin-bottom: 20px;
}

/* INPUT */
input {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border: none;
    border-radius: 8px;
}

/* BOTÕES */
button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}

/* CORES */
.depositar {
    background: #22c55e;
    color: white;
}

.sacar {
    background: #ef4444;
    color: white;
}

</style>
</head>

<body>

<div class="container">

    <h2>🏦 Meu Banco</h2>

    <div class="saldo">
        💰 R$ <?php echo number_format($dados['saldo'], 2, ',', '.'); ?>
    </div>

    <!-- DEPÓSITO -->
    <form action="deposito.php" method="POST">
        <input type="number" step="0.01" name="valor" placeholder="Depositar">
        <button class="depositar">Depositar</button>
    </form>

    <!-- SAQUE -->
    <form action="saque.php" method="POST">
        <input type="number" step="0.01" name="valor" placeholder="Sacar">
        <button class="sacar">Sacar</button>
    </form>

</div>

</body>
</html>
