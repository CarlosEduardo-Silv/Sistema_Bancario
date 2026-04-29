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
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $numero_destino = trim($_POST['numero_conta']);
    $valor = floatval($_POST['valor']);

    if ($valor <= 0) {
        $erro = "Digite um valor válido.";
    } else {
        // conta origem
        $sql = "SELECT * FROM contas WHERE usuario_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $origem = $stmt->get_result()->fetch_assoc();

        // conta destino
        $sql = "SELECT * FROM contas WHERE numero_conta = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $numero_destino);
        $stmt->execute();
        $destino = $stmt->get_result()->fetch_assoc();

        if (!$destino) {
            $erro = "Conta destino não encontrada.";
        } elseif ($destino['usuario_id'] == $usuario_id) {
            $erro = "Você não pode transferir para sua própria conta.";
        } elseif ($origem['saldo'] < $valor) {
            $erro = "Saldo insuficiente.";
        } else {
            // inicia transação segura
            $conn->begin_transaction();

            try {
                // tira da conta origem
                $sql = "UPDATE contas SET saldo = saldo - ? WHERE usuario_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("di", $valor, $usuario_id);
                $stmt->execute();

                // adiciona na conta destino
                $sql = "UPDATE contas SET saldo = saldo + ? WHERE usuario_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("di", $valor, $destino['usuario_id']);
                $stmt->execute();

                // registra saída para quem enviou
                $sql = "INSERT INTO transacoes (usuario_id, tipo, valor, conta_destino, descricao)
                        VALUES (?, 'transferencia', ?, ?, 'Transferência enviada')";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ids", $usuario_id, $valor, $numero_destino);
                $stmt->execute();

                // registra entrada para quem recebeu
                $sql = "INSERT INTO transacoes (usuario_id, tipo, valor, conta_destino, descricao)
                        VALUES (?, 'recebido', ?, ?, 'Transferência recebida')";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ids", $destino['usuario_id'], $valor, $origem['numero_conta']);
                $stmt->execute();

                $conn->commit();

                header("Location: dashboard.php");
                exit;

            } catch (Exception $e) {
                $conn->rollback();
                $erro = "Erro ao realizar transferência.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Transferência</title>

<style>
body {
    margin: 0;
    font-family: Arial;
    background: #0f172a;
    color: white;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.box {
    background: #1e293b;
    padding: 30px;
    border-radius: 15px;
    width: 330px;
    text-align: center;
}

input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
}

button {
    width: 100%;
    padding: 12px;
    background: #2563eb;
    border: none;
    color: white;
    border-radius: 8px;
    cursor: pointer;
}

button:hover {
    background: #1d4ed8;
}

.erro {
    color: #f87171;
    margin-bottom: 10px;
}

.voltar {
    display: block;
    margin-top: 15px;
    text-decoration: none;
    color: white;
    background: #475569;
    padding: 10px;
    border-radius: 8px;
}
</style>
</head>

<body>

<div class="box">
    <h2>🔁 Transferir</h2>
    <link rel="stylesheet" href="../assets/style.css">
    <?php if (!empty($erro)): ?>
        <div class="erro"><?= $erro ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="numero_conta" placeholder="Número da conta destino" required>
        <input type="number" step="0.01" name="valor" placeholder="Valor" required>
        <button>Enviar</button>
    </form>

    <a class="voltar" href="dashboard.php">Voltar</a>
</div>

</body>
</html>