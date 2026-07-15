<?php
session_start();
if(!empty($_SESSION['is_admin'])){ header("Location: dashboard.php"); exit; }

require __DIR__ . "/../db.php";

$error = "";
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $u = trim($_POST['username'] ?? '');
  $p = $_POST['password'] ?? '';

  if($u === '' || $p === ''){
    $error = "Veuillez remplir tous les champs.";
  } else {
    // Cherche l'admin par username OU email
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ? OR email = ? LIMIT 1");
    $stmt->execute([$u, $u]);
    $admin = $stmt->fetch();

    if($admin && password_verify($p, $admin['password_hash'])){
      $_SESSION['is_admin']  = true;
      $_SESSION['username']  = $admin['username'];
      $_SESSION['admin_id']  = $admin['id'];
      header("Location: dashboard.php"); exit;
    } else {
      $error = "Identifiants invalides.";
      sleep(1); // anti brute-force basique
    }
  }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Connexion — Admin</title>
  <style>
    :root {
      --bg: #0f1117; --surface: #1a1d27; --border: #2e3250;
      --accent: #6c63ff; --danger: #e05260; --text: #e8eaf6; --muted: #7b80a0;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      background: var(--bg); color: var(--text);
      font-family: 'Segoe UI', system-ui, sans-serif;
      min-height: 100vh; display: flex; align-items: center; justify-content: center;
      padding: 20px;
    }
    body::before {
      content: ''; position: fixed; inset: 0; z-index: 0;
      background: radial-gradient(ellipse at 20% 50%, rgba(108,99,255,0.08) 0%, transparent 60%),
                  radial-gradient(ellipse at 80% 20%, rgba(53,125,249,0.06) 0%, transparent 50%);
      pointer-events: none;
    }
    .card {
      background: var(--surface); border: 1px solid var(--border);
      border-radius: 20px; padding: 44px 40px; width: 100%; max-width: 420px;
      position: relative; z-index: 1;
      box-shadow: 0 24px 60px rgba(0,0,0,0.4);
      animation: fadeUp 0.5s ease;
    }
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(24px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    .logo { text-align: center; margin-bottom: 32px; }
    .logo .icon { font-size: 2.8rem; display: block; margin-bottom: 10px; }
    .logo h1 { font-size: 1.5rem; font-weight: 700; }
    .logo p { color: var(--muted); font-size: 0.88rem; margin-top: 4px; }
    .error {
      background: rgba(224,82,96,0.12); border: 1px solid rgba(224,82,96,0.3);
      color: var(--danger); border-radius: 10px; padding: 12px 16px;
      font-size: 0.88rem; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
      animation: shake 0.4s ease;
    }
    @keyframes shake {
      0%,100%{transform:translateX(0)} 20%{transform:translateX(-6px)} 60%{transform:translateX(6px)}
    }
    .field { margin-bottom: 18px; }
    label { display: block; font-size: 0.82rem; color: var(--muted); font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; }
    .input-wrap { position: relative; }
    .input-wrap .icon-left {
      position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
      font-size: 1rem; pointer-events: none;
    }
    input[type=text], input[type=password] {
      width: 100%; background: #0f1117; border: 1px solid var(--border);
      color: var(--text); border-radius: 10px; padding: 12px 14px 12px 42px;
      font-size: 0.95rem; outline: none; transition: border-color 0.2s;
    }
    input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(108,99,255,0.15); }
    .toggle-pass {
      position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
      cursor: pointer; font-size: 1rem; user-select: none;
    }
    .btn-submit {
      width: 100%; background: var(--accent); color: #fff; border: none;
      border-radius: 10px; padding: 13px; font-size: 1rem; font-weight: 700;
      cursor: pointer; transition: all 0.2s; margin-top: 6px;
    }
    .btn-submit:hover { background: #5a52e0; transform: translateY(-1px); box-shadow: 0 8px 20px rgba(108,99,255,0.35); }
    .btn-submit:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
    .links { text-align: center; margin-top: 20px; font-size: 0.85rem; color: var(--muted); }
    .links a { color: var(--accent); text-decoration: none; }
    .links a:hover { text-decoration: underline; }
    .divider { border: none; border-top: 1px solid var(--border); margin: 20px 0; }
  </style>
</head>
<body>
<div class="card">
  <div class="logo">
    <span class="icon">⚗️</span>
    <h1>ChemBlog Admin</h1>
    <p>Connectez-vous pour gérer le blog</p>
  </div>

  <?php if($error): ?>
  <div class="error">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form method="post" id="loginForm">
    <div class="field">
      <label>Utilisateur ou email</label>
      <div class="input-wrap">
        <span class="icon-left">👤</span>
        <input type="text" name="username" required autocomplete="username"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
      </div>
    </div>
    <div class="field">
      <label>Mot de passe</label>
      <div class="input-wrap">
        <span class="icon-left">🔒</span>
        <input type="password" name="password" id="passInput" required autocomplete="current-password">
        <span class="toggle-pass" onclick="togglePass()" id="eyeIcon">👁️</span>
      </div>
    </div>
    <button class="btn-submit" type="submit" id="submitBtn">Se connecter</button>
  </form>

  <hr class="divider">
  <div class="links">
    Pas encore de compte ? <a href="register.php">Créer un compte</a>
  </div>
</div>

<script>
  function togglePass(){
    const input = document.getElementById('passInput');
    const eye   = document.getElementById('eyeIcon');
    input.type  = input.type === 'password' ? 'text' : 'password';
    eye.textContent = input.type === 'password' ? '👁️' : '🙈';
  }
  document.getElementById('loginForm').addEventListener('submit', function(){
    const btn = document.getElementById('submitBtn');
    btn.textContent = '⏳ Connexion...';
    btn.disabled = true;
  });
</script>
</body>
</html>
