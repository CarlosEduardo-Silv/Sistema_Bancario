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
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valor = floatval($_POST['valor']);
    $parcelas = intval($_POST['parcelas']);
    $status = "pendente";

    if ($valor > 0 && $parcelas > 0) {
        $sql = "INSERT INTO emprestimos (usuario_id, valor, parcelas, status) 
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("idis", $usuario_id, $valor, $parcelas, $status);

        if ($stmt->execute()) {
            $msg = "Empréstimo solicitado com sucesso!";
        } else {
            $msg = "Erro ao solicitar: " . $stmt->error;
        }
    } else {
        $msg = "Preencha os dados corretamente.";
    }
}

$sql = "SELECT * FROM emprestimos WHERE usuario_id = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$emprestimos = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Empréstimo</title>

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
    width: 420px;
    text-align: center;
}

input, button {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
}

button {
    background: #2563eb;
    color: white;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}

.item {
    background: #334155;
    margin: 10px 0;
    padding: 12px;
    border-radius: 8px;
}

a {
    display: block;
    background: #475569;
    color: white;
    padding: 12px;
    margin-top: 15px;
    border-radius: 8px;
    text-decoration: none;
}

.msg {
    color: #22c55e;
}
</style>
</head>

<body>

<div class="box">
    <h1>💰 Empréstimo</h1>
    <link rel="stylesheet" href="../assets/style.css">
    <?php if (!empty($msg)): ?>
        <p class="msg"><?= $msg ?></p>
    <?php endif; ?>

    <form method="POST">
        <input type="number" step="0.01" name="valor" placeholder="Valor do empréstimo" required>
        <input type="number" name="parcelas" placeholder="Quantidade de parcelas" required>
        <button>Solicitar</button>
    </form>

    <h3>Meus pedidos</h3>

    <?php while($e = $emprestimos->fetch_assoc()): ?>
        <div class="item">
            R$ <?= number_format($e['valor'], 2, ',', '.') ?><br>
            Parcelas: <?= $e['parcelas'] ?><br>
            Status: <?= $e['status'] ?>
        </div>
    <?php endwhile; ?>

    <a href="dashboard.php">Voltar</a>
</div>

</body>
</html>