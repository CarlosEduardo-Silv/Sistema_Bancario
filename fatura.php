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

$sql = "SELECT * FROM faturas WHERE usuario_id = ? ORDER BY vencimento ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$faturas = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Faturas</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #0f172a;
    color: white;
    display: flex;
    justify-content: center;
    padding-top: 60px;
}

.box {
    background: #1e293b;
    padding: 30px;
    border-radius: 15px;
    width: 500px;
    text-align: center;
}

.item {
    background: #334155;
    padding: 12px;
    border-radius: 8px;
    margin: 10px 0;
}

.aberta {
    color: #facc15;
    font-weight: bold;
}

.paga {
    color: #22c55e;
    font-weight: bold;
}

a {
    display: block;
    background: #2563eb;
    color: white;
    padding: 12px;
    margin-top: 20px;
    border-radius: 8px;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="box">
    <h1>🧾 Minhas Faturas</h1>
    <link rel="stylesheet" href="../assets/style.css">
    <?php if ($faturas->num_rows == 0): ?>
        <p>Nenhuma fatura encontrada.</p>
    <?php endif; ?>

    <?php while($f = $faturas->fetch_assoc()): ?>
        <div class="item">
            <strong>Valor:</strong> R$ <?= number_format($f['valor'], 2, ',', '.') ?><br>
            <strong>Status:</strong> 
            <span class="<?= $f['status'] ?>"><?= ucfirst($f['status']) ?></span><br>
            <strong>Vencimento:</strong> <?= date('d/m/Y', strtotime($f['vencimento'])) ?>
        </div>
    <?php endwhile; ?>

    <a href="dashboard.php">Voltar</a>
</div>

</body>
</html>