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

$deposito = 0;
$saque = 0;
$emprestimo = 0;
$transferencia = 0;
$recebido = 0;

$sql = "SELECT tipo, SUM(valor) AS total 
        FROM transacoes 
        WHERE usuario_id = ? 
        GROUP BY tipo";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$result = $stmt->get_result();

while ($row = $result->fetch_assoc()) {
    if ($row['tipo'] == 'deposito') {
        $deposito = $row['total'];
    } elseif ($row['tipo'] == 'saque') {
        $saque = $row['total'];
    } elseif ($row['tipo'] == 'emprestimo') {
        $emprestimo = $row['total'];
    } elseif ($row['tipo'] == 'transferencia') {
        $transferencia = $row['total'];
    } elseif ($row['tipo'] == 'recebido') {
        $recebido = $row['total'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Gráfico</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
    width: 700px;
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

canvas {
    margin-top: 20px;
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
    <h1>📊 Entrada x Saída</h1>

    <canvas id="grafico"></canvas>

    <a class="voltar" href="dashboard.php">Voltar</a>
</div>

<script>
const ctx = document.getElementById('grafico');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Depósito', 'Empréstimo', 'Recebido', 'Saque', 'Transferência'],
        datasets: [{
            label: 'Total em R$',
            data: [
                <?= $deposito ?>,
                <?= $emprestimo ?>,
                <?= $recebido ?>,
                -<?= $saque ?>,
                -<?= $transferencia ?>
            ],
            backgroundColor: [
                '#22c55e',
                '#38bdf8',
                '#16a34a',
                '#ef4444',
                '#f97316'
            ],
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>