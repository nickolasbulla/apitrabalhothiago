<?php
require 'config.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: items.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare('SELECT id, password FROM users WHERE username = ?');
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $hash = '';
    $stmt->bind_result($id, $hash);
    if ($stmt->fetch() && password_verify($password, $hash)) {
        $_SESSION['user_id']  = $id;
        $_SESSION['username'] = $username;
        $_SESSION['expires']  = time() + 1800;
        header('Location: items.php');
        exit;
    }
    $error = 'Usuário ou senha inválidos.';
}

pageStart('Login');
?>

<h2>Login</h2>

<?php if (isset($_GET['expired'])): ?>
    <p class="err">Sessão expirada. Faça login novamente.</p>
<?php endif; ?>

<?php if ($error): ?>
    <p class="err"><?= e($error) ?></p>
<?php endif; ?>

<form method="POST">
    <label>Usuário<br><input name="username" required></label><br>
    <label>Senha<br><input type="password" name="password" required></label><br><br>
    <button class="btn" type="submit">Entrar</button>
</form>

<?php pageEnd();
