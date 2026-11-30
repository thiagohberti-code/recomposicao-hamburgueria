<?php
// =========================================================
// pedido_form.php - CADASTRAR (sem id) e EDITAR (com id) pedidos
// Cliente e lanche vêm de <select> carregados do banco.
// =========================================================
require 'includes/verifica_sessao.php';
require 'includes/conexao.php';
require 'includes/status.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$pedido = ['id_cliente' => 0, 'id_lanche' => 0, 'quantidade' => 1, 'status' => 'Recebido'];

// ---------- SALVAR ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cliente = (int) $_POST['id_cliente'];
    $id_lanche  = (int) $_POST['id_lanche'];
    $quantidade = (int) $_POST['quantidade'];
    $status     = $_POST['status'];

    // Garante que o status é um dos permitidos
    if (!in_array($status, $STATUS)) $status = 'Recebido';

    if ($id > 0) {
        $stmt = $conn->prepare('UPDATE pedido SET id_cliente = ?, id_lanche = ?, quantidade = ?, status = ? WHERE id_pedido = ?');
        $stmt->bind_param('iiisi', $id_cliente, $id_lanche, $quantidade, $status, $id);
    } else {
        // Pedido novo: data/hora atual gerada pelo banco com NOW()
        $stmt = $conn->prepare('INSERT INTO pedido (id_cliente, id_lanche, quantidade, data_hora, status) VALUES (?, ?, ?, NOW(), ?)');
        $stmt->bind_param('iiis', $id_cliente, $id_lanche, $quantidade, $status);
    }
    $stmt->execute();
    header('Location: pedidos.php?salvo=1');
    exit;
}

// ---------- CARREGAR PARA EDIÇÃO ----------
if ($id > 0) {
    $stmt = $conn->prepare('SELECT * FROM pedido WHERE id_pedido = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $pedido = $stmt->get_result()->fetch_assoc();
}

// ---------- DADOS DOS SELECTS (vêm do banco) ----------
$clientes = $conn->query('SELECT id_cliente, nome FROM cliente ORDER BY nome');
$lanches  = $conn->query('SELECT id_lanche, nome, preco FROM lanche ORDER BY nome');

$titulo = $id > 0 ? 'Editar pedido' : 'Novo pedido';
require 'includes/topo.php';
?>
<form method="post">
    <label>Cliente</label>
    <select name="id_cliente" required>
        <option value="">Selecione...</option>
        <?php while ($c = $clientes->fetch_assoc()): ?>
            <option value="<?= $c['id_cliente'] ?>" <?= $c['id_cliente'] == $pedido['id_cliente'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nome']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Lanche</label>
    <select name="id_lanche" required>
        <option value="">Selecione...</option>
        <?php while ($l = $lanches->fetch_assoc()): ?>
            <option value="<?= $l['id_lanche'] ?>" <?= $l['id_lanche'] == $pedido['id_lanche'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($l['nome']) ?> - R$ <?= number_format($l['preco'], 2, ',', '.') ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Quantidade</label>
    <input type="number" name="quantidade" min="1" required value="<?= $pedido['quantidade'] ?>">

    <label>Status</label>
    <select name="status">
        <?php foreach ($STATUS as $s): ?>
            <option <?= $s === $pedido['status'] ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Salvar</button>
    <a href="pedidos.php">Cancelar</a>
</form>
<?php require 'includes/rodape.php'; ?>
