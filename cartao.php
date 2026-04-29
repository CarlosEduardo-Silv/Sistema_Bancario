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

$sql = "SELECT u.nome, c.* 
        FROM usuarios u
        LEFT JOIN cartoes c ON u.id = c.usuario_id
        WHERE u.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$dados = $stmt->get_result()->fetch_assoc();

if (!$dados['id'] && $_SERVER["REQUEST_METHOD"] == "POST") {
    $numero = rand(1000,9999) . rand(1000,9999) . rand(1000,9999) . rand(1000,9999);
    $validade = date('m/y', strtotime('+4 years'));
    $cvv = rand(100,999);
    $limite = 1000.00;
    $nome = $dados['nome'];

    $sql = "INSERT INTO cartoes 
            (usuario_id, numero_cartao, nome_impresso, validade, cvv, limite_cartao, limite_usado)
            VALUES (?, ?, ?, ?, ?, ?, 0)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssd", $usuario_id, $numero, $nome, $validade, $cvv, $limite);
    $stmt->execute();

    header("Location: cartao.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Cartão</title>
<link rel="stylesheet" href="../assets/style.css">

<style>
.cartao {
    background: linear-gradient(135deg, #16a34a, #facc15, #38bdf8);
    color: white;
    padding: 25px;
    border-radius: 18px;
    text-align: left;
    margin-bottom: 20px;
}

.numero {
    font-size: 20px;
    letter-spacing: 2px;
    margin: 25px 0;
}

.info {
    display: flex;
    justify-content: space-between;
}

.limite {
    background: #eaf7ff;
    color: #0f172a;
    padding: 15px;
    border-radius: 12px;
    margin-top: 15px;
}
</style>
</head>

<body>

<div class="topo">UFBRA Card</div>

<div class="box">
    <h2>💳 Meu Cartão</h2>

    <?php if ($dados['numero_cartao']): ?>

        <div class="cartao">
            <strong>UFBRA CARD</strong>

            <div class="numero">
                <?= chunk_split($dados['numero_cartao'], 4, ' ') ?>
            </div>

            <p><?= $dados['nome_impresso'] ?></p>

            <div class="info">
                <span>Val: <?= $dados['validade'] ?></span>
                <span>CVV: <?= $dados['cvv'] ?></span>
            </div>
        </div>

        <div class="limite">
            <strong>Limite total:</strong><br>
            R$ <?= number_format($dados['limite_cartao'], 2, ',', '.') ?><br><br>

            <strong>Limite usado:</strong><br>
            R$ <?= number_format($dados['limite_usado'], 2, ',', '.') ?><br><br>

            <strong>Limite disponível:</strong><br>
            R$ <?= number_format($dados['limite_cartao'] - $dados['limite_usado'], 2, ',', '.') ?>
        </div>

    <?php else: ?>

        <form method="POST">
            <button>Criar Cartão</button>
        </form>

    <?php endif; ?>

    <a class="voltar" href="dashboard.php">Voltar</a>
</div>

</body>
</html>