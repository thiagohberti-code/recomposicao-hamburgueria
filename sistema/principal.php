<?php
// principal.php - tela principal (protegida)
require 'includes/verifica_sessao.php';
require 'includes/conexao.php';

$titulo = 'Tela principal';
require 'includes/topo.php';
?>
<p>Usuário logado: <strong><?= htmlspecialchars($_SESSION['nome']) ?></strong></p>

<div class="cards">
    <a href="clientes.php">Clientes</a>
    <a href="lanches.php">Lanches</a>
    <a href="pedidos.php">Pedidos</a>
</div>

<p><a href="logout.php" class="botao">Sair</a></p>

<?php require 'includes/rodape.php'; ?>
