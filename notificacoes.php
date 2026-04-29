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

$sql = "SELECT * FROM notificacoes WHERE usuario_id = ? ORDER BY data DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$notificacoes = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Notificações</title>
<link rel="stylesheet" href="../assets/style.css">

<style>
.item {
    background: #e0d5d5b7;
    color: black;
    padding: 12px;
    border-radius: 8px;
    margin: 10px 0;
    text-align: left;
}

small {
    color: #94a3b8;
}
</style>
</head>

<body>

<div class="topo">UFBRA Card</div>

<div class="box">
    <h1>🔔 Notificações</h1>

    <?php if ($notificacoes->num_rows == 0): ?>
        <p>Nenhuma notificação encontrada.</p>
    <?php endif; ?>

    <?php while($n = $notificacoes->fetch_assoc()): ?>
        <div class="item">
            <?= $n['mensagem'] ?><br>
            <small><?= date('d/m/Y H:i', strtotime($n['data'])) ?></small>
        </div>
    <?php endwhile; ?>

    <a class="voltar" href="dashboard.php">Voltar</a>
</div>

</body>
</html>