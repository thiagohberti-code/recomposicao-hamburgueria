<?php
// =========================================================
// pedidos.php - LISTAR (com filtro por status) e EXCLUIR pedidos
// =========================================================
require 'includes/verifica_sessao.php';
require 'includes/conexao.php';
require 'includes/status.php';

$msg = '';

// ---------- EXCLUIR ----------
if (isset($_POST['excluir'])) {
    $id = (int) $_POST['excluir'];
    $stmt = $conn->prepare('DELETE FROM pedido WHERE id_pedido = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $msg = 'Pedido excluído com sucesso.';
}

if (isset($_GET['salvo'])) $msg = 'Pedido salvo com sucesso.';

// ---------- LISTAR ----------
// JOIN junta pedido com cliente e lanche para mostrar os NOMES.
// O valor total é calculado no próprio SQL: quantidade * preço.
// DATE_FORMAT deixa a data no formato dd/mm/aaaa hh:mm.
// ORDER BY data_hora DESC = do mais recente para o mais antigo.
$sql = "SELECT p.id_pedido, c.nome AS cliente, l.nome AS lanche, p.quantidade,
               (p.quantidade * l.preco) AS valor_total,
               p.status,
               DATE_FORMAT(p.data_hora, '%d/%m/%Y %H:%i') AS data_formatada
        FROM pedido p
        JOIN cliente c ON c.id_cliente = p.id_cliente
        JOIN lanche  l ON l.id_lanche  = p.id_lanche";

$filtro = $_GET['status'] ?? '';

if ($filtro !== '') {
    // O filtro vem do usuário -> prepared statement
    $stmt = $conn->prepare($sql . ' WHERE p.status = ? ORDER BY p.data_hora DESC');
    $stmt->bind_param('s', $filtro);
    $stmt->execute();
    $pedidos = $stmt->get_result();
} else {
    $pedidos = $conn->query($sql . ' ORDER BY p.data_hora DESC');
}

$titulo = 'Pedidos';
require 'includes/topo.php';
?>
<?php if ($msg): ?><p class="ok"><?= $msg ?></p><?php endif; ?>

<a href="pedido_form.php" class="botao">+ Novo pedido</a>

<form method="get" class="filtro" style="margin-top:12px">
    <label>Filtrar por status:</label>
    <select name="status" onchange="this.form.submit()">
        <option value="">Todos</option>
        <?php foreach ($STATUS as $s): ?>
            <option <?= $s === $filtro ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
    </select>
</form>

<table>
    <tr><th>Cliente</th><th>Lanche</th><th>Qtd</th><th>Valor total</th><th>Status</th><th>Data/hora</th><th>Ações</th></tr>
    <?php while ($p = $pedidos->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($p['cliente']) ?></td>
        <td><?= htmlspecialchars($p['lanche']) ?></td>
        <td><?= $p['quantidade'] ?></td>
        <td>R$ <?= number_format($p['valor_total'], 2, ',', '.') ?></td>
        <td><?= htmlspecialchars($p['status']) ?></td>
        <td><?= $p['data_formatada'] ?></td>
        <td>
            <a href="pedido_form.php?id=<?= $p['id_pedido'] ?>">Editar</a>
            <form method="post" class="inline" onsubmit="return confirm('Excluir este pedido?')">
                <button name="excluir" value="<?= $p['id_pedido'] ?>">Excluir</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php require 'includes/rodape.php'; ?>
