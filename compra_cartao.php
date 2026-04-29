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

    if ($valor > 0) {
        // pega cartão do usuário
$sql = "SELECT limite_cartao FROM cartoes WHERE usuario_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$cartao = $stmt->get_result()->fetch_assoc();

if (!$cartao) {
    $msg = "Você não possui cartão.";
} elseif ($valor > $cartao['limite_cartao']) {
    $msg = "Limite insuficiente.";
} else {

    // diminui limite do cartão
    $sql = "UPDATE cartoes 
            SET limite_cartao = limite_cartao - ? 
            WHERE usuario_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("di", $valor, $usuario_id);
    $stmt->execute();

    // cria fatura
    $vencimento = date('Y-m-d', strtotime('+30 days'));

    $sql = "INSERT INTO faturas (usuario_id, valor, status, vencimento)
            VALUES (?, ?, 'aberta', ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ids", $usuario_id, $valor, $vencimento);
    $stmt->execute();

    // cria notificação
    $mensagem = "Nova fatura gerada no valor de R$ " . number_format($valor, 2, ',', '.') .
                " com vencimento em " . date('d/m/Y', strtotime($vencimento)) . ".";

    $sql = "INSERT INTO notificacoes (usuario_id, mensagem)
            VALUES (?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $usuario_id, $mensagem);
    $stmt->execute();

    $msg = "Compra realizada com sucesso!";
}
        $vencimento = date('Y-m-d', strtotime('+30 days'));

        $sql = "INSERT INTO faturas (usuario_id, valor, status, vencimento)
                VALUES (?, ?, 'aberta', ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ids", $usuario_id, $valor, $vencimento);
        $stmt->execute();

        $sql = "INSERT INTO notificacoes (usuario_id, mensagem)
                VALUES (?, 'Compra no cartão realizada. Nova fatura gerada.')";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();

        $msg = "Compra registrada e fatura criada!";
        // cria fatura
$sql = "INSERT INTO faturas (usuario_id, valor, status, vencimento)
        VALUES (?, ?, 'aberta', ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ids", $usuario_id, $valor, $vencimento);
$stmt->execute();

// cria notificação
$mensagem = "Nova fatura gerada no valor de R$ " . number_format($valor, 2, ',', '.') . 
            " com vencimento em " . date('d/m/Y', strtotime($vencimento)) . ".";

$sql = "INSERT INTO notificacoes (usuario_id, mensagem)
        VALUES (?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("is", $usuario_id, $mensagem);
$stmt->execute();
    }
}
?>

<form method="POST">
    <input type="number" step="0.01" name="valor" placeholder="Valor da compra" required>
    <button>Comprar no cartão</button>
</form>

<p><?= $msg ?></p>

<a href="dashboard.php">Voltar</a>