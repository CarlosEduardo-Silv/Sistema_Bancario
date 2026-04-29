<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../config/conexao.php');

if (!isset($_SESSION['usuario_id']) || $_SESSION['tipo'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM emprestimos WHERE id = ? AND status = 'pendente'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();

$emprestimo = $stmt->get_result()->fetch_assoc();

if ($emprestimo) {
    $usuario_id = $emprestimo['usuario_id'];
    $valor = $emprestimo['valor'];

    $conn->begin_transaction();

    try {
        $sql = "UPDATE emprestimos SET status = 'aprovado' WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $sql = "UPDATE contas SET saldo = saldo + ? WHERE usuario_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("di", $valor, $usuario_id);
        $stmt->execute();

        $sql = "INSERT INTO transacoes (usuario_id, tipo, valor, descricao)
                VALUES (?, 'emprestimo', ?, 'Empréstimo aprovado')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("id", $usuario_id, $valor);
        $stmt->execute();
        $sql = "INSERT INTO notificacoes (usuario_id, mensagem)
        VALUES (?, 'Seu empréstimo foi aprovado e o valor caiu na conta.')";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $conn->commit();
    } catch (Exception $e) {
        $conn->rollback();
    }
}

header("Location: admin.php");
exit;