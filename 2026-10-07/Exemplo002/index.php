<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>Cadastro de Alunos — HTML → PHP</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:system-ui,Segoe UI,Arial;max-width:720px;margin:24px auto;padding:0 16px}
    form{display:grid;gap:12px;margin-top:16px}
    label{display:grid;gap:6px}
    input[type="text"],input[type="email"],input[type="date"]{padding:10px;border:1px solid #ccc;border-radius:8px}
    .row{display:flex;align-items:center;gap:8px}
    button{padding:10px 16px;border:0;background:#0a7;color:#fff;border-radius:8px;cursor:pointer}
    .msg{margin-top:12px;padding:10px;border-radius:8px}
    .ok{background:#e8fff3;border:1px solid #b6f0cd;color:#064}
    .erro{background:#ffebee;border:1px solid #ffcdd2;color:#b00020}
  </style>
</head>
<body>
  <h1>Cadastro de Alunos</h1>
  <p>Preencha e clique em <b>Salvar</b>. Os dados serão enviados para <code>inserir.php</code> gravar no MySQL.</p>

  <?php
    // Mensagem de retorno (opcional): ?ok=1&msg=...
    $ok  = isset($_GET['ok']) && $_GET['ok'] !== '';
    $msg = isset($_GET['msg']) ? htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8') : '';
    if ($ok || $msg) {
        $cls = $ok ? 'ok' : 'erro';
        echo "<div class='msg {$cls}'>".$msg?:($ok?'Operação realizada.':'Ocorreu um erro.')."</div>";
    }
  ?>

  <form method="post" action="inserir.php" novalidate>
    <label>
      Nome *
      <input type="text" name="nome" placeholder="Maria da Silva" required>
    </label>

    <label>
      E-mail *
      <input type="email" name="email" placeholder="maria@email.com" required>
    </label>

    <label>
      Nascimento * (AAAA-MM-DD)
      <input type="date" name="nascimento" required>
    </label>

    <div class="row">
      <input type="checkbox" id="ativo" name="ativo" checked>
      <label for="ativo">Ativo</label>
    </div>

    <button type="submit">Salvar</button>
  </form>
</body>
</html>
