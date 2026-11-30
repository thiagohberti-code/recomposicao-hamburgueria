<?php
// topo.php - cabeçalho e menu comuns (reaproveitamento de código)
// Espera que a variável $titulo esteja definida antes do include.
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo) ?> - Brasa & Pão</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
<header>
    <strong>🍔 Brasa & Pão</strong>
    <nav>
        <a href="principal.php">Início</a>
        <a href="clientes.php">Clientes</a>
        <a href="lanches.php">Lanches</a>
        <a href="pedidos.php">Pedidos</a>
        <a href="logout.php" class="sair">Sair</a>
    </nav>
</header>
<main>
<h1><?= htmlspecialchars($titulo) ?></h1>
