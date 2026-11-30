<?php
// =========================================================
// conexao.php - conexão ÚNICA com o banco (reaproveitada por todas as páginas)
// Para rodar em outro computador, basta alterar estas 4 linhas.
// =========================================================
$host  = 'localhost';
$user  = 'root';
$senha = '';
$banco = 'hamburgueria_db';

// Faz o mysqli lançar exceção em caso de erro (assim dá para usar try/catch)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli($host, $user, $senha, $banco);
$conn->set_charset('utf8mb4');
