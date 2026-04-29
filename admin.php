<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../config/conexao.php');

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$usuarios = $conn->query("SELECT * FROM usuarios");
$contas = $conn->query("SELECT * FROM contas");
$transacoes = $conn->query("SELECT * FROM transacoes ORDER BY data DESC");

$emprestimos = $conn->query("
    SELECT e.id, e.valor, e.parcelas, e.status, u.nome, u.username
    FROM emprestimos e
    JOIN usuarios u ON e.usuario_id = u.id
    ORDER BY e.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Painel Admin</title>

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
    width: 90%;
    margin: 40px auto;
}

h1 {
    text-align: center;
    color: #16a34a;
    margin-bottom: 30px;
}

.card {
    background: white;
    color: #0f172a;
    padding: 22px;
    border-radius: 18px;
    margin-bottom: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
    border-top: 8px solid #facc15;
}

.card h2 {
    color: #16a34a;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    color: #0284c7;
    padding: 12px;
    border-bottom: 2px solid #cbd5e1;
}

td {
    padding: 12px;
    text-align: center;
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

a {
    display: inline-block;
    margin-top: 20px;
    background: #2563eb;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
}

a:hover {
    background: #1d4ed8;
}

.btn-aprovar {
    background: #22c55e;
}

.btn-aprovar:hover {
    background: #16a34a;
}
</style>
</head>

<body>

<div class="topo">UFBRA Card - Painel Admin</div>

<div class="container">

<h1>⚙️ Painel Admin</h1>

<div class="card">
    <h2>👤 Usuários</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Usuário</th>
            <th>Email</th>
            <th>Tipo</th>
        </tr>

        <?php while($u = $usuarios->fetch_assoc()): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= $u['nome'] ?></td>
            <td><?= $u['username'] ?></td>
            <td><?= $u['email'] ?></td>
            <td><?= $u['tipo'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<div class="card">
    <h2>🏦 Contas</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Usuário</th>
            <th>Nº Conta</th>
            <th>Saldo</th>
        </tr>

        <?php while($c = $contas->fetch_assoc()): ?>
        <tr>
            <td><?= $c['id'] ?></td>
            <td><?= $c['usuario_id'] ?></td>
            <td><?= $c['numero_conta'] ?></td>
            <td>R$ <?= number_format($c['saldo'], 2, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<div class="card">
    <h2>💰 Empréstimos</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Valor</th>
            <th>Parcelas</th>
            <th>Status</th>
            <th>Ação</th>
        </tr>

        <?php while($e = $emprestimos->fetch_assoc()): ?>
        <tr>
            <td><?= $e['id'] ?></td>
            <td><?= $e['nome'] ?> (<?= $e['username'] ?>)</td>
            <td>R$ <?= number_format($e['valor'], 2, ',', '.') ?></td>
            <td><?= $e['parcelas'] ?></td>
            <td><?= $e['status'] ?></td>
            <td>
                <?php if (trim($e['status']) === 'pendente'): ?>
                    <a class="btn-aprovar" href="aprovar_emprestimo.php?id=<?= $e['id'] ?>">Aprovar</a>
                <?php else: ?>
                    —
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<div class="card">
    <h2>📊 Transações</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Usuário</th>
            <th>Tipo</th>
            <th>Valor</th>
            <th>Data</th>
        </tr>

        <?php while($t = $transacoes->fetch_assoc()): ?>
        <tr>
            <td><?= $t['id'] ?></td>
            <td><?= $t['usuario_id'] ?></td>
            <td class="<?= $t['tipo'] ?>"><?= ucfirst($t['tipo']) ?></td>
            <td>R$ <?= number_format($t['valor'], 2, ',', '.') ?></td>
            <td><?= date('d/m/Y H:i', strtotime($t['data'])) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<a href="dashboard.php">⬅ Voltar</a>

</div>

</body>
</html>