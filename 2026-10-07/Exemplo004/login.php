<?php
session_start();
$mensagem = isset($_GET['msg']) ? $_GET['msg'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = trim($_POST['usuario'] ?? '');
  $p = trim($_POST['senha'] ?? '');
  if ($u === 'aluno' && $p === 'aluno123') {
    $_SESSION['usuario'] = 'aluno';
    $base = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
    header("Location: {$base}/menu.php");
    exit;
  } else {
    $mensagem = "Usuário ou senha inválidos.";
  }
}
?>
<!doctype html><meta charset="utf-8"><title>Login</title>
<h1>Login</h1>
<?php if ($mensagem): ?><p style="color:#b00;"><?= htmlspecialchars($mensagem) ?></p><?php endif; ?>
<form method="post" action="">
  <p>Usuário: <input name="usuario" required></p>
  <p>Senha: <input type="password" name="senha" required></p>
  <p><button type="submit">Entrar</button></p>
</form>
<p><a href="index.php">Voltar à saudação</a></p>
