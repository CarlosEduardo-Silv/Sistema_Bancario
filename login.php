<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include('../config/conexao.php');

$erro = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $senha = trim($_POST['senha']);

    $sql = "SELECT * FROM usuarios WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && $user['senha'] === $senha) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['tipo'] = $user['tipo'];

        header("Location: ../paginas/dashboard.php");
        exit;
    } else {
        $erro = "Login inválido";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>UFBRA Card - Login</title>
<link rel="stylesheet" href="../assets/style.css">
</head>

<body>

<div class="topo">UFBRA Card</div>

<div class="box">
    <h2>Login</h2>

    <?php if (!empty($erro)): ?>
        <p class="erro"><?= $erro ?></p>
    <?php endif; ?>

    <form method="POST">
        <input name="username" placeholder="Usuário" required>
        <input name="senha" type="password" placeholder="Senha" required>
        <button>Entrar</button>
    </form>

    <a class="voltar" href="cadastro.php">Criar conta</a>
</div>

</body>
</html>