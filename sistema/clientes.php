<?php
// =========================================================
// clientes.php - LISTAR e EXCLUIR clientes
// =========================================================
require 'includes/verifica_sessao.php';
require 'includes/conexao.php';

$msg = '';
$erro = '';

// ---------- EXCLUIR ----------
if (isset($_POST['excluir'])) {
    $id = (int) $_POST['excluir'];
    try {
        $stmt = $conn->prepare('DELETE FROM cliente WHERE id_cliente = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $msg = 'Cliente excluído com sucesso.';
    } catch (mysqli_sql_exception $e) {
        // 1451 = erro de chave estrangeira (cliente tem pedidos)
        if ($e->getCode() == 1451) {
            $erro = 'Não é possível excluir este cliente porque ele possui pedidos cadastrados.';
        } else {
            $erro = 'Erro ao excluir o cliente.';
        }
    }
}

if (isset($_GET['salvo'])) $msg = 'Cliente salvo com sucesso.';

// ---------- LISTAR ----------
$clientes = $conn->query('SELECT * FROM cliente ORDER BY nome');

$titulo = 'Clientes';
require 'includes/topo.php';
?>
<?php if ($msg):  ?><p class="ok"><?= $msg ?></p><?php endif; ?>
<?php if ($erro): ?><p class="erro"><?= $erro ?></p><?php endif; ?>

<a href="cliente_form.php" class="botao">+ Novo cliente</a>

<table>
    <tr><th>Nome</th><th>Telefone</th><th>Endereço</th><th>Ações</th></tr>
    <?php while ($c = $clientes->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($c['nome']) ?></td>
        <td><?= htmlspecialchars($c['telefone']) ?></td>
        <td><?= htmlspecialchars($c['endereco']) ?></td>
        <td>
            <a href="cliente_form.php?id=<?= $c['id_cliente'] ?>">Editar</a>
            <form method="post" class="inline" onsubmit="return confirm('Excluir este cliente?')">
                <button name="excluir" value="<?= $c['id_cliente'] ?>">Excluir</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<?php require 'includes/rodape.php'; ?>
