<?php
// =========================================================
// cliente_form.php - CADASTRAR (sem id) e EDITAR (com id)
// =========================================================
require 'includes/verifica_sessao.php';
require 'includes/conexao.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$cliente = ['nome' => '', 'telefone' => '', 'endereco' => ''];

// ---------- SALVAR ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];

    if ($id > 0) {
        $stmt = $conn->prepare('UPDATE cliente SET nome = ?, telefone = ?, endereco = ? WHERE id_cliente = ?');
        $stmt->bind_param('sssi', $nome, $telefone, $endereco, $id);
    } else {
        $stmt = $conn->prepare('INSERT INTO cliente (nome, telefone, endereco) VALUES (?, ?, ?)');
        $stmt->bind_param('sss', $nome, $telefone, $endereco);
    }
    $stmt->execute();
    header('Location: clientes.php?salvo=1');
    exit;
}

// ---------- CARREGAR PARA EDIÇÃO ----------
if ($id > 0) {
    $stmt = $conn->prepare('SELECT * FROM cliente WHERE id_cliente = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $cliente = $stmt->get_result()->fetch_assoc();
}

$titulo = $id > 0 ? 'Editar cliente' : 'Novo cliente';
require 'includes/topo.php';
?>
<form method="post">
    <label>Nome</label>
    <input name="nome" maxlength="100" required value="<?= htmlspecialchars($cliente['nome']) ?>">
    <label>Telefone</label>
    <input name="telefone" maxlength="20" required value="<?= htmlspecialchars($cliente['telefone']) ?>">
    <label>Endereço</label>
    <input name="endereco" maxlength="150" required value="<?= htmlspecialchars($cliente['endereco']) ?>">
    <button type="submit">Salvar</button>
    <a href="clientes.php">Cancelar</a>
</form>
<?php require 'includes/rodape.php'; ?>
