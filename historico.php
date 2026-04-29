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

$sql = "SELECT * FROM transacoes WHERE usuario_id = ? ORDER BY data DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Histórico</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #eaf7ff;
    color: #0f172a;
}

.topo {
    background: linear-gradient(90deg, #16a34a, #facc15, #38bdf8);
    padding: 18px;
    text-align: center;
    color: white;
    font-size: 26px;
    font-weight: bold;
}

.container {
    width: 760px;
    margin: 60px auto;
    background: white;
    padding: 30px;
    border-radius: 18px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    border-top: 8px solid #facc15;
}

h1 {
    color: #16a34a;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}

th {
    color: #0284c7;
    padding: 12px;
    border-bottom: 2px solid #cbd5e1;
}

td {
    padding: 13px;
    border-bottom: 1px solid #e2e8f0;
    color: #0f172a;
}

.deposito,
.recebido,
.emprestimo {
    color: #16a34a;
    font-weight: bold;
}

.saque,
.transferencia {
    color: #dc2626;
    font-weight: bold;
}

.voltar {
    display: block;
    margin-top: 25px;
    background: #2563eb;
    color: white;
    padding: 12px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
}

.voltar:hover {
    background: #1d4ed8;
}
</style>
</head>

<body>

<div class="topo">UFBRA Card</div>

<div class="container">
    <h1>📜 Histórico de Transações</h1>

    <?php if ($result->num_rows == 0): ?>
        <p>Nenhuma transação encontrada.</p>
    <?php else: ?>

    <table>
        <tr>
            <th>Tipo</th>
            <th>Valor</th>
            <th>Data</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td class="<?= $row['tipo'] ?>">
                <?= ucfirst($row['tipo']) ?>
            </td>
            <td>
                R$ <?= number_format($row['valor'], 2, ',', '.') ?>
            </td>
            <td>
                <?= date('d/m/Y H:i', strtotime($row['data'])) ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <?php endif; ?>

    <a class="voltar" href="dashboard.php">Voltar</a>
</div>

</body>
</html>