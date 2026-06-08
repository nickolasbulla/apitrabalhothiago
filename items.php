<?php
require 'config.php';
requireAuth();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        $s = $conn->prepare('INSERT INTO items (name, description) VALUES (?, ?)');
        $s->bind_param('ss', $_POST['name'], $_POST['description']);
        $s->execute();
    } elseif ($action === 'update') {
        $s = $conn->prepare('UPDATE items SET name=?, description=? WHERE id=?');
        $s->bind_param('ssi', $_POST['name'], $_POST['description'], $_POST['id']);
        $s->execute();
    } elseif ($action === 'delete') {
        $s = $conn->prepare('DELETE FROM items WHERE id=?');
        $s->bind_param('i', $_POST['id']);
        $s->execute();
    }

    header('Location: items.php');
    exit;
}

if (isset($_GET['edit'])) {
    $s = $conn->prepare('SELECT * FROM items WHERE id=?');
    $s->bind_param('i', $_GET['edit']);
    $s->execute();
    $item = $s->get_result()->fetch_assoc();

    if (!$item) {
        header('Location: items.php');
        exit;
    }

    pageStart('Editar Item');
?>

    <p><a href="items.php">← Voltar</a></p>
    <h2>Editar Item #<?= $item['id'] ?></h2>

    <form method="POST">
        <input type="hidden" name="action" value="update">
        <input type="hidden" name="id" value="<?= $item['id'] ?>">
        <label>
            Nome<br><input name="name" value="<?= e($item['name']) ?>" required>
        </label><br>
        <label>
            Descrição<br><input name="description" value="<?= e($item['description']) ?>">
        </label><br><br>
        <button class="btn">Salvar</button>
        <a class="btn" href="items.php">Cancelar</a>
    </form>

<?php
    pageEnd();
    exit;
}

date_default_timezone_set('America/Sao_Paulo');
$remaining  = max(0, $_SESSION['expires'] - time());
$expires_at = date('d/m/Y H:i:s', $_SESSION['expires']);
$items = $conn->query('SELECT * FROM items')->fetch_all(MYSQLI_ASSOC);

pageStart('Items');
?>

<h2>
    Items
    &nbsp;<a class="btn btn-r" href="logout.php">Sair</a>
</h2>
<p>Sessão expira em: <strong><?= $expires_at ?></strong> (<span id="timer"></span>)</p>
<script>
    var expires = <?= $_SESSION['expires'] ?>;
    function tick() {
        var rem = Math.max(0, expires - Math.floor(Date.now() / 1000));
        document.getElementById('timer').textContent = Math.floor(rem / 60) + ' min ' + (rem % 60) + ' seg restantes';
        if (rem > 0) setTimeout(tick, 1000);
    }
    tick();
</script>

<h3>Novo Item</h3>
<form method="POST">
    <input type="hidden" name="action" value="create">
    <label>
        Nome<br><input name="name" placeholder="Nome" required>
    </label><br>
    <label>
        Descrição<br><input name="description" placeholder="Descrição">
    </label><br><br>
    <button class="btn">Adicionar</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Descrição</th>
        <th>Ações</th>
    </tr>

    <?php if (!$items): ?>
        <tr>
            <td colspan="4">Nenhum item cadastrado.</td>
        </tr>
        <?php else: foreach ($items as $i): ?>
            <tr>
                <td><?= $i['id'] ?></td>
                <td><?= e($i['name']) ?></td>
                <td><?= e($i['description']) ?></td>
                <td>
                    <a class="btn" href="items.php?edit=<?= $i['id'] ?>">Editar</a>
                    <form method="POST" style="display:inline" onsubmit="return confirm('Excluir?')">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" value="<?= $i['id'] ?>">
                        <button class="btn btn-r">Excluir</button>
                    </form>
                </td>
            </tr>
    <?php endforeach;
    endif; ?>
</table>

<?php pageEnd();
