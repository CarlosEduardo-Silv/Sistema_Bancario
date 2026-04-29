<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../config/conexao.php');

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];
$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valor = floatval($_POST['valor']);

    if ($valor <= 0) {
        $erro = "Digite um valor válido.";
    } else {
        $sql = "UPDATE contas SET saldo = saldo + ? WHERE usuario_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("di", $valor, $usuario_id);
        $stmt->execute();

        $sql2 = "INSERT INTO transacoes (usuario_id, tipo, valor) VALUES (?, 'deposito', ?)";
        $stmt2 = $conn->prepare($sql2);
        $stmt2->bind_param("id", $usuario_id, $valor);
        $stmt2->execute();

        header("Location: dashboard.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Depósito</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="topo">UFBRA Card</div>

<div class="box">
    <h2>💸 Depositar</h2>

    <?php if (!empty($erro)): ?>
        <div class="erro"><?= $erro ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="number" step="0.01" name="valor" placeholder="Valor" required>
        <button>Depositar</button>
    </form>

    <a class="voltar" href="dashboard.php">Voltar</a>
</div>

</body>
</html>