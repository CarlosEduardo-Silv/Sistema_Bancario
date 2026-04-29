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

$sql = "SELECT saldo FROM contas WHERE usuario_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$result = $stmt->get_result();
$dados = $result->fetch_assoc();
$saldo = $dados['saldo'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>UFBRA Card</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eaf7ff;
            color: #0f172a;
        }

        .topo {
            background: linear-gradient(90deg, #16a34a, #facc15, #38bdf8);
            padding: 18px 35px;
            color: white;
            font-size: 26px;
            font-weight: bold;
        }

        .layout {
            display: flex;
            min-height: calc(100vh - 70px);
        }

        .menu {
            width: 230px;
            background: #064e3b;
            padding: 25px 15px;
        }

        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px;
            margin-bottom: 10px;
            border-radius: 10px;
            background: rgba(255,255,255,0.08);
        }

        .menu a:hover {
            background: #38bdf8;
            color: #062e20;
        }

        .conteudo {
            flex: 1;
            padding: 40px;
        }

        .card-saldo {
            background: white;
            border-radius: 18px;
            padding: 30px;
            max-width: 420px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
            border-top: 8px solid #facc15;
        }

        .card-saldo h2 {
            margin-top: 0;
            color: #16a34a;
        }

        .saldo {
            font-size: 38px;
            font-weight: bold;
            color: #0284c7;
            margin: 20px 0;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 18px;
            margin-top: 30px;
        }

        .atalho {
            background: white;
            padding: 22px;
            border-radius: 15px;
            text-decoration: none;
            color: #0f172a;
            font-weight: bold;
            box-shadow: 0 8px 18px rgba(0,0,0,0.10);
            border-left: 6px solid #38bdf8;
        }

        .atalho:hover {
            transform: translateY(-3px);
            transition: 0.2s;
            border-left-color: #16a34a;
        }

        .admin {
            border-left-color: #facc15;
        }

        .sair {
            background: #dc2626 !important;
        }
    </style>
</head>

<body>

<div class="topo">
    UFBRA Card
</div>

<div class="layout">

    <div class="menu">
        <a href="dashboard.php">🏠 Início</a>
        <a href="deposito.php">💸 Depositar</a>
        <a href="saque.php">🏧 Sacar</a>
        <a href="transferencia.php">🔁 Transferir</a>
        <a href="historico.php">📜 Histórico</a>
        <a href="grafico.php">📊 Gráfico</a>
        <a href="cartao.php">💳 Cartão</a>
        <a href="emprestimo.php">💰 Empréstimo</a>
        <a href="fatura.php">🧾 Faturas</a>
        <a href="notificacoes.php">🔔 Notificações</a>

        <?php if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'admin'): ?>
            <a href="admin.php">⚙️ Painel Admin</a>
        <?php endif; ?>

        <a class="sair" href="../auth/logout.php">🚪 Sair</a>
    </div>

    <div class="conteudo">
        <div class="card-saldo">
            <h2>Saldo disponível</h2>

            <div class="saldo">
                R$ <?= number_format($saldo, 2, ',', '.') ?>
            </div>

            <p>Bem-vindo ao seu painel UFBRA Card.</p>
        </div>

        <div class="cards">
            <a class="atalho" href="deposito.php">💸 Depositar</a>
            <a class="atalho" href="saque.php">🏧 Sacar</a>
            <a class="atalho" href="transferencia.php">🔁 Transferir</a>
            <a class="atalho" href="cartao.php">💳 Meu Cartão</a>
            <a class="atalho" href="fatura.php">🧾 Faturas</a>
            <a class="atalho" href="notificacoes.php">🔔 Notificações</a>

            <?php if (isset($_SESSION['tipo']) && $_SESSION['tipo'] === 'admin'): ?>
                <a class="atalho admin" href="admin.php">⚙️ Admin</a>
            <?php endif; ?>
        </div>
    </div>

</div>

</body>
</html>