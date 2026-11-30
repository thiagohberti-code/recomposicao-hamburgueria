<?php
// =========================================================
// lanches.php - LISTAR e EXCLUIR lanches (cardápio)
// =========================================================
require 'includes/verifica_sessao.php';
require 'includes/conexao.php';

$msg = '';
$erro = '';

// ---------- EXCLUIR ----------
if (isset($_POST['excluir'])) {
    $id = (int) $_POST['excluir'];
    try {
        $stmt = $conn->prepare('DELETE FROM lanche WHERE id_lanche = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $msg = 'Lanche excluído com sucesso.';
    } catch (mysqli_sql_exception $e) {
        // 1451 = erro de chave estrangeira (lanche está em algum pedido)
        if ($e->getCode() == 1451) {
            $erro = 'Não é possível excluir este lanche porque ele está em pedidos cadastrados.';
        } else {
            $erro = 'Erro ao excluir o lanche.';
        }
    }
}

if (isset($_GET['salvo'])) $msg = 'Lanche salvo com sucesso.';

// ---------- LISTAR ----------
// Para ordenar pelo preço: troque "ORDER BY nome" por "ORDER BY preco"
$lanches = $conn->query('SELECT * FROM lanche ORDER BY nome');

$titulo = 'Lanches';
require 'includes/topo.php';
?>
<?php if ($msg):  ?><p class="ok"><?= $msg ?></p><?php endif; ?>
<?php if ($erro): ?><p class="erro"><?= $erro ?></p><?php endif; ?>

<a href="lanche_form.php" class="botao">+ Novo lanche</a>

<table>
    <tr><th>Nome</th><th>Categoria</th><th>Preço</th><th>Ações</th></tr>
    <?php while ($l = $lanches->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($l['nome']) ?></td>
        <td><?= htmlspecialchars($l['categoria']) ?></td>
        <td>R$ <?= number_format($l['preco'], 2, ',', '.') ?></td>
        <td>
            <a href="lanche_form.php?id=<?= $l['id_lanche'] ?>">Editar</a>
            <form method="post" class="inline" onsubmit="return confirm('Excluir este lanche?')">
                <button name="excluir" value="<?= $l['id_lanche'] ?>">Excluir</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php require 'includes/rodape.php'; ?>
