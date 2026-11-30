<?php
// =========================================================
// lanche_form.php - CADASTRAR (sem id) e EDITAR (com id)
// =========================================================
require 'includes/verifica_sessao.php';
require 'includes/conexao.php'; 

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$lanche = ['nome' => '', 'categoria' => '', 'preco' => ''];

// ---------- SALVAR ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome      = $_POST['nome'];
    $categoria = $_POST['categoria'];
    $preco     = (float) str_replace(',', '.', $_POST['preco']); // aceita 32,90 ou 32.90

    if ($id > 0) {
        $stmt = $conn->prepare('UPDATE lanche SET nome = ?, categoria = ?, preco = ? WHERE id_lanche = ?');
        $stmt->bind_param('ssdi', $nome, $categoria, $preco, $id);
    } else {
        $stmt = $conn->prepare('INSERT INTO lanche (nome, categoria, preco) VALUES (?, ?, ?)');
        $stmt->bind_param('ssd', $nome, $categoria, $preco);
    }
    $stmt->execute();
    header('Location: lanches.php?salvo=1');
    exit;
}

// ---------- CARREGAR PARA EDIÇÃO ----------
if ($id > 0) {
    $stmt = $conn->prepare('SELECT * FROM lanche WHERE id_lanche = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $lanche = $stmt->get_result()->fetch_assoc();
}

$titulo = $id > 0 ? 'Editar lanche' : 'Novo lanche';
require 'includes/topo.php';
?>
<form method="post">
    <label>Nome</label>
    <input name="nome" maxlength="60" required value="<?= htmlspecialchars($lanche['nome']) ?>">
    <label>Categoria</label>
    <input name="categoria" maxlength="30" required value="<?= htmlspecialchars($lanche['categoria']) ?>">
    <label>Preço (R$)</label>
    <input name="preco" type="number" step="0.01" min="0" required value="<?= htmlspecialchars($lanche['preco']) ?>">
    <button type="submit">Salvar</button>
    <a href="lanches.php">Cancelar</a>
</form>
<?php require 'includes/rodape.php'; ?>
