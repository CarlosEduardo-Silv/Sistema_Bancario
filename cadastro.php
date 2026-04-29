<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../config/conexao.php');

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = trim($_POST['nome']);
    $cpf = trim($_POST['cpf']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $senha = trim($_POST['senha']);
    $tipo = "usuario";

    $sql = "INSERT INTO usuarios (nome, cpf, email, username, senha, tipo)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $nome, $cpf, $email, $username, $senha, $tipo);

    if ($stmt->execute()) {
        $usuario_id = $conn->insert_id;
        $numero_conta = "000" . $usuario_id;

        $sqlConta = "INSERT INTO contas (usuario_id, numero_conta, saldo)
                     VALUES (?, ?, 0.00)";

        $stmtConta = $conn->prepare($sqlConta);
        $stmtConta->bind_param("is", $usuario_id, $numero_conta);
        $stmtConta->execute();

        $mensagem = "Cadastro realizado com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar. Usuário, CPF ou e-mail já existe.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>UFBRA Card - Cadastro</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="topo">UFBRA Card</div>

<div class="box">
    <h2>📝 Criar Conta</h2>

    <?php if (!empty($mensagem)): ?>
        <p class="msg"><?= $mensagem ?></p>
    <?php endif; ?>

    <form method="POST">
        <input name="nome" placeholder="Nome completo" required>
        <input name="cpf" placeholder="CPF" required>
        <input name="email" type="email" placeholder="E-mail" required>
        <input name="username" placeholder="Usuário" required>
        <input name="senha" type="password" placeholder="Senha" required>
        <button>Cadastrar</button>
    </form>

    <a class="voltar" href="login.php">Já tenho conta</a>
</div>

</body>
</html>