<?php
// index.php – prihlásenie a registrácia
session_start();
require 'config.php';

// Ak je už prihlásený, presmeruj na app
if (!empty($_SESSION['user_id'])) {
    header('Location: app.php');
    exit;
}

$error   = '';
$regError = '';
$regOk    = false;
$tab      = 'login'; // ktorá karta je aktívna

// ── REGISTRÁCIA ──────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $tab      = 'register';
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email']    ?? '');
    $pass     = $_POST['password']      ?? '';
    $pass2    = $_POST['password2']     ?? '';

    if (mb_strlen($username) < 3) {
        $regError = 'Meno musí mať aspoň 3 znaky.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $regError = 'Zadajte platný e-mail.';
    } elseif (mb_strlen($pass) < 6) {
        $regError = 'Heslo musí mať aspoň 6 znakov.';
    } elseif ($pass !== $pass2) {
        $regError = 'Heslá sa nezhodujú.';
    } else {
        $pdo   = getPDO();
        $check = $pdo->prepare('SELECT id FROM users WHERE username = ? OR email = ?');
        $check->execute([$username, $email]);
        if ($check->fetch()) {
            $regError = 'Meno alebo e-mail už existuje.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $ins  = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            $ins->execute([$username, $email, $hash]);
            $regOk = true;
            $tab   = 'login';
        }
    }
}

// ── PRIHLÁSENIE ──────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = trim($_POST['username'] ?? '');
    $pass     = $_POST['password']      ?? '';

    $pdo  = getPDO();
    $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    // Podpora pre plain-text heslá z demo dát AJ pre hashované
    $valid = $user && (password_verify($pass, $user['password']) || $pass === $user['password']);

    if ($valid) {
        session_regenerate_id(true);
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['username'] = $user['username'];
        header('Location: app.php');
        exit;
    } else {
        $error = 'Nesprávne meno alebo heslo.';
    }
}
?>
<!DOCTYPE html>
<html lang="sk">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DevApp — Prihlásenie</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Mono:wght@400;500&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --bg: #0f0f11; --surface: #18181d; --surface2: #222229;
      --border: #2e2e38; --accent: #c8f04b; --accent2: #7c6fff;
      --danger: #ff4d6d; --text: #e8e8ef; --muted: #72727e; --radius: 10px;
    }
    html { font-size: 16px; }
    body { font-family: 'DM Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; line-height: 1.6; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; }
    .auth-card { width: 100%; max-width: 420px; background: var(--surface); border: 1px solid var(--border); border-radius: 14px; padding: 2.5rem; }
    .auth-logo { text-align: center; margin-bottom: 1.75rem; }
    .auth-logo h1 { font-family: 'DM Serif Display', serif; font-size: 2rem; }
    .auth-logo p { color: var(--muted); font-size: .9rem; margin-top: .3rem; }
    .tabs { display: flex; gap: .35rem; margin-bottom: 1.75rem; background: var(--surface2); border-radius: 8px; padding: .3rem; }
    .tab-btn { flex: 1; padding: .5rem; border: none; border-radius: 6px; background: transparent; color: var(--muted); font-family: 'DM Sans', sans-serif; font-size: .875rem; font-weight: 500; cursor: pointer; transition: all .15s; }
    .tab-btn.active { background: var(--surface); color: var(--text); }
    .tab-pane { display: none; }
    .tab-pane.active { display: block; }
    .form-group { margin-bottom: 1rem; }
    label { display: block; font-size: .75rem; font-weight: 600; text-transform: uppercase; letter-spacing: .06em; color: var(--muted); margin-bottom: .4rem; }
    input { width: 100%; background: var(--surface2); border: 1px solid var(--border); border-radius: 7px; padding: .6rem .85rem; color: var(--text); font-family: 'DM Sans', sans-serif; font-size: .9rem; outline: none; transition: border-color .15s, box-shadow .15s; }
    input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(200,240,75,.12); }
    input::placeholder { color: var(--muted); }
    .form-row { display: flex; gap: .75rem; }
    .form-row .form-group { flex: 1; }
    .btn { display: block; width: 100%; padding: .65rem; background: var(--accent); color: #0f0f11; border: none; border-radius: 7px; font-family: 'DM Sans', sans-serif; font-size: .9rem; font-weight: 600; cursor: pointer; transition: background .15s; margin-top: 1.25rem; }
    .btn:hover { background: #d4f567; }
    .alert { padding: .7rem 1rem; border-radius: 7px; font-size: .875rem; margin-bottom: 1rem; border: 1px solid transparent; }
    .alert-error   { background: rgba(255,77,109,.1); border-color: rgba(255,77,109,.3); color: var(--danger); }
    .alert-success { background: rgba(200,240,75,.1); border-color: rgba(200,240,75,.3); color: var(--accent); }
    .dev-hint { margin-top: 1.5rem; padding: .75rem; background: var(--surface2); border-radius: 7px; font-size: .78rem; color: var(--muted); font-family: 'DM Mono', monospace; }
  </style>
</head>
<body>
<div class="auth-card">
  <div class="auth-logo">
    <h1>DevApp</h1>
    <p>Školský projekt — Todo &amp; Chat</p>
  </div>

  <div class="tabs">
    <button class="tab-btn <?= $tab==='login'    ? 'active' : '' ?>" onclick="switchTab('login')">Prihlásenie</button>
    <button class="tab-btn <?= $tab==='register' ? 'active' : '' ?>" onclick="switchTab('register')">Registrácia</button>
  </div>

  <!-- LOGIN -->
  <div id="pane-login" class="tab-pane <?= $tab==='login' ? 'active' : '' ?>">
    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($regOk): ?>
      <div class="alert alert-success">Účet vytvorený! Prihláste sa.</div>
    <?php endif; ?>
    <form method="post">
      <input type="hidden" name="action" value="login">
      <div class="form-group">
        <label>Používateľské meno</label>
        <input type="text" name="username" placeholder="napr. test" autocomplete="username">
      </div>
      <div class="form-group">
        <label>Heslo</label>
        <input type="password" name="password" placeholder="••••••••" autocomplete="current-password">
      </div>
      <button class="btn" type="submit">Prihlásiť sa →</button>
    </form>
    <div class="dev-hint">
      Demo účty:<br>
      test / password123<br>
      admin / admin123
    </div>
  </div>

  <!-- REGISTER -->
  <div id="pane-register" class="tab-pane <?= $tab==='register' ? 'active' : '' ?>">
    <?php if ($regError): ?>
      <div class="alert alert-error"><?= htmlspecialchars($regError) ?></div>
    <?php endif; ?>
    <form method="post">
      <input type="hidden" name="action" value="register">
      <div class="form-group">
        <label>Používateľské meno</label>
        <input type="text" name="username" placeholder="min. 3 znaky" autocomplete="username">
      </div>
      <div class="form-group">
        <label>E-mail</label>
        <input type="email" name="email" placeholder="vas@email.sk" autocomplete="email">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label>Heslo</label>
          <input type="password" name="password" placeholder="min. 6 znakov" autocomplete="new-password">
        </div>
        <div class="form-group">
          <label>Zopakovať</label>
          <input type="password" name="password2" placeholder="••••••••" autocomplete="new-password">
        </div>
      </div>
      <button class="btn" type="submit">Registrovať sa →</button>
    </form>
  </div>
</div>

<script>
function switchTab(name) {
  document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('pane-' + name).classList.add('active');
  event.target.classList.add('active');
}
</script>
</body>
</html>