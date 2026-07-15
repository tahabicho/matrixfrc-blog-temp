<?php
session_start();
// Optionnel : désactiver l'inscription si déjà connecté
if(!empty($_SESSION['is_admin'])){ header("Location: dashboard.php"); exit; }

require __DIR__ . "/../db.php";

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $username = trim($_POST['username'] ?? '');
  $email    = trim($_POST['email'] ?? '');
  $password = $_POST['password'] ?? '';
  $confirm  = $_POST['confirm'] ?? '';

  if($username === '' || $email === '' || $password === '')
    $error = "Tous les champs sont obligatoires.";
  elseif(!filter_var($email, FILTER_VALIDATE_EMAIL))
    $error = "Adresse email invalide.";
  elseif(strlen($password) < 8)
    $error = "Le mot de passe doit contenir au moins 8 caractères.";
  elseif($password !== $confirm)
    $error = "Les mots de passe ne correspondent pas.";
  else {
    // Vérifier si username ou email existe déjà
    $check = $pdo->prepare("SELECT id FROM admins WHERE username=? OR email=? LIMIT 1");
    $check->execute([$username, $email]);
    if($check->fetch()){
      $error = "Ce nom d'utilisateur ou email est déjà utilisé.";
    } else {
      $hash = password_hash($password, PASSWORD_DEFAULT);
      $stmt = $pdo->prepare("INSERT INTO admins (username, email, password_hash, created_at) VALUES (?,?,?,NOW())");
      $stmt->execute([$username, $email, $hash]);
      $success = "Compte créé ! Vous pouvez maintenant vous connecter.";
    }
  }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Inscription — Admin</title>
  <style>
    :root {
      --bg: #0f1117; --surface: #1a1d27; --border: #2e3250;
      --accent: #6c63ff; --danger: #e05260; --success: #22c55e;
      --text: #e8eaf6; --muted: #7b80a0;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      background: var(--bg); color: var(--text);
      font-family: 'Segoe UI', system-ui, sans-serif;
      min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px;
    }
    body::before {
      content: ''; position: fixed; inset: 0; z-index: 0;
      background: radial-gradient(ellipse at 80% 50%, rgba(108,99,255,0.08) 0%, transparent 60%),
                  radial-gradient(ellipse at 20% 20%, rgba(34,197,94,0.05) 0%, transparent 50%);
      pointer-events: none;
    }
    .card {
      background: var(--surface); border: 1px solid var(--border);
      border-radius: 20px; padding: 44px 40px; width: 100%; max-width: 460px;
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
    .alert {
      border-radius: 10px; padding: 12px 16px; font-size: 0.88rem;
      margin-bottom: 20px; display: flex; align-items: center; gap: 8px;
    }
    .alert.error { background: rgba(224,82,96,0.12); border: 1px solid rgba(224,82,96,0.3); color: var(--danger); }
    .alert.success { background: rgba(34,197,94,0.12); border: 1px solid rgba(34,197,94,0.3); color: var(--success); }
    .field { margin-bottom: 16px; }
    label { display: block; font-size: 0.82rem; color: var(--muted); font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 8px; }
    .input-wrap { position: relative; }
    .icon-left { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); pointer-events: none; }
    input[type=text], input[type=email], input[type=password] {
      width: 100%; background: #0f1117; border: 1px solid var(--border);
      color: var(--text); border-radius: 10px; padding: 12px 14px 12px 42px;
      font-size: 0.95rem; outline: none; transition: border-color 0.2s;
    }
    input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(108,99,255,0.15); }
    input.valid { border-color: var(--success); }
    input.invalid { border-color: var(--danger); }
    .hint { font-size: 0.77rem; color: var(--muted); margin-top: 5px; }
    /* Password strength */
    .strength-bar { height: 4px; border-radius: 4px; background: #2e3250; margin-top: 8px; overflow: hidden; }
    .strength-fill { height: 100%; border-radius: 4px; transition: width 0.3s, background 0.3s; width: 0; }
    .strength-label { font-size: 0.76rem; margin-top: 4px; }
    .toggle-pass {
      position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
      cursor: pointer; font-size: 1rem; user-select: none;
    }
    .btn-submit {
      width: 100%; background: var(--accent); color: #fff; border: none;
      border-radius: 10px; padding: 13px; font-size: 1rem; font-weight: 700;
      cursor: pointer; transition: all 0.2s; margin-top: 8px;
    }
    .btn-submit:hover { background: #5a52e0; transform: translateY(-1px); box-shadow: 0 8px 20px rgba(108,99,255,0.35); }
    .btn-submit:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
    .divider { border: none; border-top: 1px solid var(--border); margin: 20px 0; }
    .links { text-align: center; font-size: 0.85rem; color: var(--muted); }
    .links a { color: var(--accent); text-decoration: none; }
    .links a:hover { text-decoration: underline; }
  </style>
</head>
<body>
<div class="card">
  <div class="logo">
    <span class="icon">🔐</span>
    <h1>Créer un compte</h1>
    <p>Accès administration ChemBlog</p>
  </div>

  <?php if($error): ?>
  <div class="alert error">⚠️ <?= htmlspecialchars($error) ?></div>
  <?php elseif($success): ?>
  <div class="alert success">✅ <?= htmlspecialchars($success) ?> <a href="login.php" style="color:inherit;font-weight:700;">→ Connexion</a></div>
  <?php endif; ?>

  <?php if(!$success): ?>
  <form method="post" id="registerForm" novalidate>
    <div class="field">
      <label>Nom d'utilisateur</label>
      <div class="input-wrap">
        <span class="icon-left">👤</span>
        <input type="text" name="username" id="username" required
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
               oninput="validateUsername(this)">
      </div>
      <div class="hint">Lettres, chiffres et _ uniquement</div>
    </div>

    <div class="field">
      <label>Adresse email</label>
      <div class="input-wrap">
        <span class="icon-left">📧</span>
        <input type="email" name="email" id="email" required
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
               oninput="validateEmail(this)">
      </div>
    </div>

    <div class="field">
      <label>Mot de passe</label>
      <div class="input-wrap">
        <span class="icon-left">🔒</span>
        <input type="password" name="password" id="password" required
               oninput="checkStrength(this.value)" autocomplete="new-password">
        <span class="toggle-pass" onclick="togglePass('password','eye1')" id="eye1">👁️</span>
      </div>
      <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
      <div class="strength-label" id="strengthLabel"></div>
    </div>

    <div class="field">
      <label>Confirmer le mot de passe</label>
      <div class="input-wrap">
        <span class="icon-left">🔑</span>
        <input type="password" name="confirm" id="confirm" required
               oninput="checkMatch()" autocomplete="new-password">
        <span class="toggle-pass" onclick="togglePass('confirm','eye2')" id="eye2">👁️</span>
      </div>
      <div class="hint" id="matchHint"></div>
    </div>

    <button class="btn-submit" type="submit" id="submitBtn">Créer le compte</button>
  </form>
  <?php endif; ?>

  <hr class="divider">
  <div class="links">Déjà un compte ? <a href="login.php">Se connecter</a></div>
</div>

<script>
  function togglePass(id, eyeId){
    const inp = document.getElementById(id), eye = document.getElementById(eyeId);
    inp.type = inp.type === 'password' ? 'text' : 'password';
    eye.textContent = inp.type === 'password' ? '👁️' : '🙈';
  }
  function validateUsername(inp){
    const ok = /^[a-zA-Z0-9_]{3,}$/.test(inp.value);
    inp.className = ok ? 'valid' : (inp.value ? 'invalid' : '');
  }
  function validateEmail(inp){
    const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(inp.value);
    inp.className = ok ? 'valid' : (inp.value ? 'invalid' : '');
  }
  function checkStrength(val){
    const fill = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');
    let score = 0;
    if(val.length >= 8) score++;
    if(/[A-Z]/.test(val)) score++;
    if(/[0-9]/.test(val)) score++;
    if(/[^A-Za-z0-9]/.test(val)) score++;
    const levels = [
      {w:'0%', c:'transparent', t:''},
      {w:'25%', c:'#e05260', t:'Faible'},
      {w:'50%', c:'#f59e0b', t:'Moyen'},
      {w:'75%', c:'#6c63ff', t:'Bien'},
      {w:'100%', c:'#22c55e', t:'Fort 💪'},
    ];
    fill.style.width = levels[score].w;
    fill.style.background = levels[score].c;
    label.textContent = levels[score].t;
    label.style.color = levels[score].c;
  }
  function checkMatch(){
    const p = document.getElementById('password').value;
    const c = document.getElementById('confirm');
    const hint = document.getElementById('matchHint');
    if(!c.value) return;
    if(p === c.value){ c.className='valid'; hint.textContent='✅ Les mots de passe correspondent'; hint.style.color='#22c55e'; }
    else { c.className='invalid'; hint.textContent='❌ Ne correspondent pas'; hint.style.color='#e05260'; }
  }
</script>
</body>
</html>
