<?php
// =========================================================
// verifica_sessao.php - incluído no topo de TODA página interna
// 1) bloqueia quem não está logado
// 2) expira a sessão após 5 minutos sem atividade
// 3) renova o tempo a cada acesso
// =========================================================
session_start();

$TEMPO_LIMITE = 5 * 60; // 5 minutos em segundos (para 2 min: 2 * 60)

// 1) Não está logado? Volta para o login.
if (!isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit;
}

// 2) Passou do tempo sem atividade? Destrói a sessão e avisa.
if (time() - $_SESSION['ultimo_acesso'] > $TEMPO_LIMITE) {
    session_unset();    // limpa as variáveis
    session_destroy();  // destrói a sessão
    header('Location: index.php?msg=expirada');
    exit;
}

// 3) Ainda dentro do tempo: renova o horário do último acesso.
$_SESSION['ultimo_acesso'] = time();
