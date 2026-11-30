<?php
// =========================================================
// index.php - tela de LOGIN (página pública)
// =========================================================
session_start();
require 'includes/conexao.php';

$erro = '';

// Mensagem vinda do verifica_sessao.php quando o tempo acabou
if (isset($_GET['msg']) && $_GET['msg'] === 'expirada') {
    $erro = 'Sessão expirada';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    // Busca o usuário SÓ pelo e-mail (prepared statement).
    // A senha NÃO vai no WHERE: o banco guarda o hash, que é diferente a cada geração.
    $stmt = $conn->prepare('SELECT id_usuario, nome, senha FROM usuario WHERE email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();

    // password_verify() pega o "sal" que está dentro do hash, gera o hash da senha
    // digitada do mesmo jeito e compara.
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true); // novo id de sessão após login (segurança)
        $_SESSION['id_usuario']    = $usuario['id_usuario'];
        $_SESSION['nome']          = $usuario['nome'];
        $_SESSION['ultimo_acesso'] = time(); // começa a contar os 5 minutos
        header('Location: principal.php');
        exit;
    } else {
        // Mesma mensagem para e-mail errado ou senha errada (não dá pista ao invasor)
        $erro = 'Usuário ou senha inválidos';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Brasa & Pão</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<main class="login">
    <h1>🍔 Brasa & Pão</h1>
    <?php if ($erro): ?>
        <p class="erro"><?= $erro ?></p>
    <?php endif; ?>
    <form method="post">
        <label>E-mail</label>
        <input type="email" name="email" required>
        <label>Senha</label>
        <input type="password" name="senha" required>
        <button type="submit">Entrar</button>
    </form>
</main>
</body>
</html>
