<?php
session_start();
if(empty($_SESSION['is_admin'])){ header("Location: login.php"); exit; }
require __DIR__ . "/../db.php";

// 1. GÉNÉRATION DU TOKEN CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function slugify(string $text): string {
    $text = strtolower(trim($text));
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    return preg_replace('~-+~', '-', $text) ?: 'article';
}

// 2. FONCTION DE NETTOYAGE HTML ANTI-XSS NATIVE
function clean_html_xss($html) {
    if (empty(trim($html))) return '';
    
    $dom = new DOMDocument();
    libxml_use_internal_errors(true);
    // Envelopper dans une div avec encodage UTF-8 pour forcer le bon parsing
    $dom->loadHTML('<?xml encoding="utf-8" ?><div>' . $html . '</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
    libxml_clear_errors();

    $xpath = new DOMXPath($dom);

    // Supprimer les balises dangereuses
    $nodes = $xpath->query('//script | //style | //iframe | //object | //embed | //applet | //link | //meta');
    foreach ($nodes as $node) {
        $node->parentNode->removeChild($node);
    }

    // Supprimer les attributs d'événements JavaScript (onclick, onmouseover...)
    $nodes = $xpath->query('//*[@*[starts-with(name(), "on")]]');
    foreach ($nodes as $node) {
        // Copier les attributs dans un tableau pour éviter de modifier la liste pendant l'itération
        $attributes = [];
        foreach ($node->attributes as $attr) { $attributes[] = $attr->name; }
        foreach ($attributes as $attrName) {
            if (stripos($attrName, 'on') === 0) {
                $node->removeAttribute($attrName);
            }
        }
    }

    // Supprimer les liens de type "javascript:"
    $links = $xpath->query('//a | //img');
    foreach ($links as $link) {
        if ($link->hasAttribute('href') && stripos(trim($link->getAttribute('href')), 'javascript:') === 0) {
            $link->removeAttribute('href');
        }
        if ($link->hasAttribute('src') && stripos(trim($link->getAttribute('src')), 'javascript:') === 0) {
            $link->removeAttribute('src');
        }
    }

    // Récupérer uniquement le contenu intérieur de la div englobante
    $wrapper = $dom->documentElement;
    $clean_html = '';
    foreach ($wrapper->childNodes as $child) {
        $clean_html .= $dom->saveHTML($child);
    }
    return $clean_html;
}

$error = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    // VÉRIFICATION DU TOKEN CSRF
    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = "Requête invalide ou session expirée (Erreur CSRF).";
    } else {
        $title        = trim($_POST['title']   ?? '');
        $slug         = trim($_POST['slug']    ?? '');
        $excerpt      = trim($_POST['excerpt'] ?? '');
        $content      = trim($_POST['content'] ?? '');
        $is_published = isset($_POST['is_published']) ? 1 : 0;

        // Validations
        if($title === '') {
            $error = "Le titre est obligatoire.";
        } elseif(strip_tags($content) === '') {
            $error = "Le contenu est obligatoire.";
        } else {
            // Nettoyage sécurisé du HTML
            $content = clean_html_xss($content);

            if($slug === '') $slug = slugify($title);

            // 3. AMÉLIORATION : SLUG UNIQUE INCRÉMENTÉ (ex: article-1, article-2)
            $original_slug = $slug;
            $counter = 1;
            while(true) {
                $check = $pdo->prepare("SELECT id FROM posts WHERE slug = ? LIMIT 1");
                $check->execute([$slug]);
                if(!$check->fetch()) break; // Le slug est unique, on sort de la boucle
                
                $slug = $original_slug . '-' . $counter;
                $counter++;
            }

            // Upload image
            $filename = null;
            if(!empty($_FILES['cover']['name']) && $_FILES['cover']['error'] === UPLOAD_ERR_OK){
                $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                $maxSize = 5 * 1024 * 1024;
                $type    = mime_content_type($_FILES['cover']['tmp_name']);
                $size    = $_FILES['cover']['size'];

                if(!isset($allowed[$type])) {
                    $error = "Format non supporté. Utilisez JPG, PNG ou WEBP.";
                } elseif($size > $maxSize) {
                    $error = "Image trop lourde (max 5 Mo).";
                } else {
                    $uploadDir = realpath(__DIR__ . "/../") . DIRECTORY_SEPARATOR . "uploads" . DIRECTORY_SEPARATOR;
                    if(!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                    $ext      = $allowed[$type];
                    
                    // 4. AMÉLIORATION : UNIQID POUR ÉVITER LES COLLISIONS
                    $filename = $slug . "-" . uniqid() . "." . $ext;
                    
                    if(!move_uploaded_file($_FILES['cover']['tmp_name'], $uploadDir . $filename)){
                        $error    = "Échec de l'upload. Vérifiez les permissions du dossier uploads/.";
                        $filename = null;
                    }
                }
            }

            if(!$error){
                $stmt = $pdo->prepare("INSERT INTO posts (title,slug,excerpt,content,cover_image,is_published) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$title, $slug, $excerpt, $content, $filename, $is_published]);
                header("Location: dashboard.php?created=1"); exit;
            }
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Nouvel article — ChemBlog Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --green:       #006633;
      --green-dk:    #004d26;
      --green-light: #e8f5ee;
      --green-glow:  rgba(0,102,51,0.18);
      --gold:        #c8a84b;
      --bg:          #f0f4f1;
      --surface:     #ffffff;
      --surface2:    #f5faf7;
      --border:      #d0e4d8;
      --text:        #1a1a2e;
      --muted:       #6b7c72;
      --danger:      #d63163;
      --danger-bg:   rgba(214,49,99,0.08);
      --success:     #22c55e;
      --radius:      14px;
      --shadow:      0 4px 24px rgba(0,102,51,0.10);
      --transition:  0.25s ease;
    }
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    body { font-family:'Inter',sans-serif; background:var(--bg); color:var(--text); min-height:100vh; }

    /* ── SIDEBAR ── */
    .sidebar {
      position:fixed; top:0; left:0; height:100vh; width:240px;
      background:var(--green-dk); display:flex; flex-direction:column;
      z-index:100; box-shadow:4px 0 20px rgba(0,0,0,0.15);
    }
    .sidebar-logo {
      display:flex; align-items:center; gap:12px;
      padding:24px 20px 20px; border-bottom:1px solid rgba(255,255,255,0.1); margin-bottom:12px;
    }
    .logo-icon { width:40px; height:40px; border-radius:10px; background:var(--gold); display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
    .logo-text { color:#fff; font-weight:800; font-size:1.1rem; line-height:1.1; }
    .logo-sub  { color:rgba(255,255,255,0.5); font-size:0.72rem; }
    .nav-section { padding:8px 12px 4px; font-size:0.68rem; font-weight:700; text-transform:uppercase; letter-spacing:0.1em; color:rgba(255,255,255,0.35); }
    .nav-item {
      display:flex; align-items:center; gap:12px; padding:10px 20px;
      color:rgba(255,255,255,0.7); text-decoration:none; font-size:0.88rem; font-weight:600;
      transition:var(--transition); margin:2px 10px; border-radius:10px;
    }
    .nav-item i { width:18px; text-align:center; font-size:0.85rem; }
    .nav-item:hover          { background:rgba(255,255,255,0.1); color:#fff; }
    .nav-item.active         { background:var(--gold); color:var(--green-dk); }
    .nav-item.active i       { color:var(--green-dk); }
    .sidebar-footer          { margin-top:auto; padding:12px 10px; border-top:1px solid rgba(255,255,255,0.1); }
    .nav-item.logout         { color:rgba(255,100,100,0.8); }
    .nav-item.logout:hover   { background:rgba(214,49,99,0.15); color:#ff8080; }

    /* ── MAIN ── */
    .main { margin-left:240px; min-height:100vh; display:flex; flex-direction:column; }

    .topbar {
      background:var(--surface); border-bottom:3px solid var(--green);
      padding:16px 32px; display:flex; align-items:center; justify-content:space-between;
      position:sticky; top:0; z-index:50; box-shadow:0 2px 12px rgba(0,0,0,0.06);
    }
    .topbar-left { display:flex; align-items:center; gap:16px; }
    .btn-back {
      display:inline-flex; align-items:center; gap:7px;
      background:var(--green-light); color:var(--green);
      border:1px solid rgba(0,102,51,0.2); padding:8px 16px; border-radius:8px;
      text-decoration:none; font-size:0.85rem; font-weight:600; transition:var(--transition);
    }
    .btn-back:hover { background:var(--green); color:#fff; }
    .topbar h1 { font-size:1.2rem; font-weight:800; color:var(--green); display:flex; align-items:center; gap:10px; }
    .topbar h1 span { color:var(--muted); font-weight:400; font-size:0.9rem; }
    .status-pill {
      display:flex; align-items:center; gap:8px;
      background:var(--green-light); border:1px solid rgba(0,102,51,0.2);
      border-radius:20px; padding:6px 16px; font-size:0.82rem; font-weight:600; color:var(--green);
    }
    .status-dot { width:8px; height:8px; border-radius:50%; background:var(--success); animation:pulse 2s infinite; }
    @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.4} }

    .content { padding:28px 32px; flex:1; }

    .alert {
      border-radius:10px; padding:14px 18px; margin-bottom:22px;
      display:flex; align-items:center; gap:12px; font-size:0.9rem; font-weight:600;
      animation:slideIn 0.3s ease;
    }
    @keyframes slideIn { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }
    .alert.error { background:var(--danger-bg); border:1px solid rgba(214,49,99,0.25); color:var(--danger); }

    .editor-layout { display:grid; grid-template-columns:1fr 320px; gap:22px; align-items:start; }

    /* ── CARD ── */
    .card { background:var(--surface); border:1px solid var(--border); border-radius:var(--radius); overflow:hidden; box-shadow:var(--shadow); margin-bottom:20px; }
    .card-header { padding:16px 22px; border-bottom:1px solid var(--border); display:flex; align-items:center; gap:10px; background:var(--surface2); }
    .card-icon { width:32px; height:32px; border-radius:8px; background:var(--green-light); color:var(--green); display:flex; align-items:center; justify-content:center; font-size:0.9rem; flex-shrink:0; }
    .card-header h2 { font-size:0.9rem; font-weight:700; }
    .card-header p  { font-size:0.75rem; color:var(--muted); margin-top:1px; }
    .card-body { padding:22px; }

    /* ── FIELDS ── */
    .field { margin-bottom:18px; }
    .field:last-child { margin-bottom:0; }
    .field label { display:block; font-size:0.78rem; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; color:var(--muted); margin-bottom:7px; }
    .field label .req { color:var(--danger); }
    .field label .opt { color:var(--muted); font-weight:400; text-transform:none; letter-spacing:0; font-size:0.75rem; }
    input[type=text] {
      width:100%; background:#fff; border:1.5px solid var(--border); color:var(--text);
      border-radius:9px; padding:11px 14px; font-size:0.95rem; font-family:'Inter',sans-serif;
      outline:none; transition:border-color var(--transition),box-shadow var(--transition);
    }
    input[type=text]:focus { border-color:var(--green); box-shadow:0 0 0 3px var(--green-glow); }
    .input-hint { font-size:0.75rem; color:var(--muted); margin-top:5px; }

    .slug-wrap { display:flex; border:1.5px solid var(--border); border-radius:9px; overflow:hidden; transition:border-color var(--transition),box-shadow var(--transition); }
    .slug-wrap:focus-within { border-color:var(--green); box-shadow:0 0 0 3px var(--green-glow); }
    .slug-prefix { background:var(--green-light); color:var(--green); padding:11px 12px; font-size:0.8rem; font-weight:600; white-space:nowrap; border-right:1px solid var(--border); }
    .slug-wrap input { border:none; border-radius:0; box-shadow:none; flex:1; }
    .slug-wrap input:focus { border:none; box-shadow:none; }

    .excerpt-wrap { position:relative; }
    .excerpt-wrap textarea {
      width:100%; background:#fff; border:1.5px solid var(--border); color:var(--text);
      border-radius:9px; padding:11px 14px; font-size:0.92rem; font-family:'Inter',sans-serif;
      outline:none; resize:none; height:90px; line-height:1.6;
      transition:border-color var(--transition),box-shadow var(--transition);
    }
    .excerpt-wrap textarea:focus { border-color:var(--green); box-shadow:0 0 0 3px var(--green-glow); }
    .excerpt-counter { position:absolute; bottom:10px; right:12px; font-size:0.72rem; color:var(--muted); font-weight:600; pointer-events:none; }
    .excerpt-counter.warn { color:var(--gold); }
    .excerpt-counter.over { color:var(--danger); }

    /* ═══════════════════════════════════════
       ÉDITEUR WYSIWYG
    ═══════════════════════════════════════ */
    .wysiwyg-wrap {
      border:1.5px solid var(--border); border-radius:10px; overflow:hidden;
      transition:border-color var(--transition),box-shadow var(--transition);
    }
    .wysiwyg-wrap:focus-within { border-color:var(--green); box-shadow:0 0 0 3px var(--green-glow); }

    /* Barre d'outils WYSIWYG */
    .wysiwyg-toolbar {
      background:var(--green-light); border-bottom:1px solid var(--border);
      padding:8px 12px; display:flex; flex-wrap:wrap; gap:4px; align-items:center;
    }
    .wysiwyg-sep {
      width:1px; height:24px; background:rgba(0,102,51,0.2);
      margin:0 4px; flex-shrink:0;
    }
    .tb {
      height:30px; min-width:30px; padding:0 8px;
      border:none; background:transparent; color:var(--green);
      border-radius:6px; cursor:pointer;
      display:inline-flex; align-items:center; justify-content:center;
      font-size:0.82rem; font-weight:700; font-family:'Inter',sans-serif;
      transition:var(--transition); gap:4px; white-space:nowrap;
    }
    .tb:hover  { background:rgba(0,102,51,0.12); }
    .tb.active { background:var(--green); color:#fff; }
    .tb i      { font-size:0.8rem; }

    /* Select taille de police */
    .tb-select {
      height:30px; background:#fff; border:1px solid var(--border);
      color:var(--text); border-radius:6px; padding:0 8px;
      font-size:0.8rem; font-family:'Inter',sans-serif;
      cursor:pointer; outline:none; transition:var(--transition);
    }
    .tb-select:focus { border-color:var(--green); }

    /* Select couleur de texte */
    .tb-color {
      height:30px; width:36px; border:1px solid var(--border);
      border-radius:6px; cursor:pointer; padding:2px 3px; background:#fff;
    }

    /* Zone éditable */
    .wysiwyg-editor {
      min-height:380px; padding:22px 24px;
      background:#fff; outline:none;
      font-family:'Merriweather', Georgia, serif;
      font-size:1rem; line-height:1.85; color:var(--text);
      overflow-y:auto;
    }
    /* Placeholder */
    .wysiwyg-editor:empty::before {
      content: attr(data-placeholder);
      color:#bbb; pointer-events:none;
      font-family:'Inter',sans-serif; font-size:0.95rem;
    }
    /* Styles dans l'éditeur */
    .wysiwyg-editor h2 { font-size:1.4rem; font-weight:800; color:var(--green); margin:20px 0 10px; font-family:'Inter',sans-serif; border-bottom:2px solid var(--green-light); padding-bottom:6px; }
    .wysiwyg-editor h3 { font-size:1.15rem; font-weight:700; color:var(--green-dk); margin:16px 0 8px; font-family:'Inter',sans-serif; }
    .wysiwyg-editor h4 { font-size:1rem; font-weight:700; color:var(--muted); margin:12px 0 6px; font-family:'Inter',sans-serif; }
    .wysiwyg-editor p  { margin-bottom:14px; }
    .wysiwyg-editor ul,
    .wysiwyg-editor ol { margin:0 0 14px 24px; }
    .wysiwyg-editor li { margin-bottom:6px; }
    .wysiwyg-editor blockquote {
      border-left:4px solid var(--gold); background:var(--green-light);
      padding:12px 18px; border-radius:0 8px 8px 0;
      color:var(--muted); font-style:italic; margin:16px 0;
    }
    .wysiwyg-editor a { color:var(--green); text-decoration:underline; }
    .wysiwyg-editor img { max-width:100%; border-radius:8px; margin:8px 0; }
    .wysiwyg-editor code { background:var(--green-light); color:var(--green-dk); padding:2px 6px; border-radius:4px; font-size:0.88em; }
    .wysiwyg-editor table { width:100%; border-collapse:collapse; margin:14px 0; }
    .wysiwyg-editor th { background:var(--green); color:#fff; padding:10px 14px; text-align:left; }
    .wysiwyg-editor td { padding:9px 14px; border-bottom:1px solid var(--border); }
    .wysiwyg-editor tr:nth-child(even) td { background:var(--green-light); }

    /* Stats barre */
    .word-stats {
      display:flex; gap:20px; padding:8px 16px;
      background:var(--green-light); font-size:0.75rem; color:var(--green);
      border-top:1px solid var(--border);
    }
    .word-stats b { font-weight:700; }

    /* ── UPLOAD ── */
    .upload-zone {
      border:2px dashed var(--border); border-radius:10px; padding:28px 20px;
      text-align:center; cursor:pointer; transition:var(--transition);
      position:relative; background:var(--surface2);
    }
    .upload-zone:hover, .upload-zone.dragover { border-color:var(--green); background:var(--green-light); }
    .upload-zone input[type=file] { position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; height:100%; }
    .upload-icon { width:52px; height:52px; border-radius:12px; background:var(--green-light); color:var(--green); display:flex; align-items:center; justify-content:center; font-size:1.4rem; margin:0 auto 12px; }
    .upload-title { font-weight:700; font-size:0.9rem; margin-bottom:4px; }
    .upload-sub   { font-size:0.78rem; color:var(--muted); }
    #previewImg   { display:none; width:100%; height:160px; object-fit:cover; border-radius:8px; margin-top:12px; }
    .remove-img   { display:none; margin-top:10px; background:var(--danger-bg); border:1px solid rgba(214,49,99,0.2); color:var(--danger); border-radius:7px; padding:6px 14px; font-size:0.8rem; font-weight:600; cursor:pointer; width:100%; transition:var(--transition); }
    .remove-img:hover { background:var(--danger); color:#fff; }

    /* ── TOGGLE ── */
    .toggle-card { display:flex; align-items:center; justify-content:space-between; padding:14px 16px; background:var(--surface2); border:1.5px solid var(--border); border-radius:10px; margin-bottom:12px; transition:var(--transition); }
    .toggle-card:hover { border-color:var(--green); }
    .toggle-info h3 { font-size:0.88rem; font-weight:700; }
    .toggle-info p  { font-size:0.75rem; color:var(--muted); margin-top:2px; }
    .toggle-switch  { position:relative; width:46px; height:25px; flex-shrink:0; }
    .toggle-switch input { opacity:0; width:0; height:0; }
    .toggle-slider  { position:absolute; inset:0; background:#ddd; border-radius:25px; cursor:pointer; transition:0.3s; }
    .toggle-slider::before { content:''; position:absolute; width:17px; height:17px; left:4px; top:4px; background:#fff; border-radius:50%; transition:0.3s; box-shadow:0 1px 4px rgba(0,0,0,0.2); }
    .toggle-switch input:checked + .toggle-slider           { background:var(--green); }
    .toggle-switch input:checked + .toggle-slider::before   { transform:translateX(21px); }

    /* ── BOUTONS ── */
    .btn-submit {
      width:100%; background:var(--green); color:#fff; border:none;
      border-radius:10px; padding:14px; font-size:1rem; font-weight:800;
      cursor:pointer; transition:var(--transition);
      display:flex; align-items:center; justify-content:center; gap:10px;
      font-family:'Inter',sans-serif;
    }
    .btn-submit:hover { background:var(--green-dk); transform:translateY(-2px); box-shadow:0 8px 24px rgba(0,102,51,0.3); }
    .btn-submit:disabled { opacity:0.6; cursor:not-allowed; transform:none; }
    .btn-draft {
      width:100%; background:#fff; color:var(--muted); border:1.5px solid var(--border);
      border-radius:10px; padding:11px; font-size:0.88rem; font-weight:600;
      cursor:pointer; transition:var(--transition); margin-top:10px; font-family:'Inter',sans-serif;
    }
    .btn-draft:hover { border-color:var(--green); color:var(--green); background:var(--green-light); }

    /* ── CONSEILS ── */
    .tip-item { display:flex; gap:10px; font-size:0.82rem; color:var(--muted); align-items:flex-start; }
    .tip-item + .tip-item { margin-top:10px; }
    .tip-item i { color:var(--green); flex-shrink:0; margin-top:2px; }

    /* ── RESPONSIVE ── */
    @media(max-width:1024px){ .editor-layout { grid-template-columns:1fr; } }
    @media(max-width:768px){
      .sidebar { display:none; }
      .main    { margin-left:0; }
      .topbar  { padding:12px 16px; }
      .content { padding:18px 16px; }
    }
  </style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
  <div class="sidebar-logo">
    <div class="logo-icon"><i class="fas fa-flask"></i></div>
    <div>
        <div class="logo-text">ChemBlog</div>
        <div class="logo-sub">Administration</div>
    </div>
  </div>
  <div class="nav-section">Navigation</div>
  <a class="nav-item" href="dashboard.php"><i class="fas fa-gauge"></i> Dashboard</a>
  <a class="nav-item active" href="new.php"><i class="fas fa-pen-to-square"></i> Nouvel article</a>
  <a class="nav-item" href="../index.php" target="_blank"><i class="fas fa-eye"></i> Voir le blog</a>
  <div class="sidebar-footer">
    <a class="nav-item logout" href="logout.php"><i class="fas fa-right-from-bracket"></i> Déconnexion</a>
  </div>
</div>

<!-- MAIN -->
<div class="main">

  <div class="topbar">
    <div class="topbar-left">
      <a class="btn-back" href="dashboard.php"><i class="fas fa-arrow-left"></i> Retour</a>
      <h1><i class="fas fa-pen-to-square" style="color:var(--gold)"></i> Nouvel article <span>— Rédaction</span></h1>
    </div>
    <div class="status-pill" id="statusPill">
      <div class="status-dot"></div> Brouillon en cours
    </div>
  </div>

  <div class="content">

    <?php if($error): ?>
    <div class="alert error"><i class="fas fa-triangle-exclamation"></i> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" id="postForm">
      
      <!-- TOKEN CSRF (Sécurité) -->
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
      
      <!-- Champ caché qui reçoit le HTML de l'éditeur WYSIWYG -->
      <input type="hidden" name="content" id="contentHidden">

      <div class="editor-layout">

        <!-- ── COLONNE GAUCHE ── -->
        <div>

          <!-- Infos principales -->
          <div class="card">
            <div class="card-header">
              <div class="card-icon"><i class="fas fa-circle-info"></i></div>
              <div><h2>Informations principales</h2><p>Titre, URL et résumé</p></div>
            </div>
            <div class="card-body">

              <div class="field">
                <label>Titre <span class="req">*</span></label>
                <input type="text" name="title" id="titleInput" required
                       placeholder="Ex : Réactions acide-base en laboratoire"
                       value="<?= htmlspecialchars($_POST['title'] ?? '') ?>"
                       oninput="autoSlug()">
              </div>

              <div class="field">
                <label>Slug <span class="opt">(URL — auto-généré)</span></label>
                <div class="slug-wrap">
                  <span class="slug-prefix">blog/</span>
                  <input type="text" name="slug" id="slugInput"
                         placeholder="reactions-acide-base"
                         value="<?= htmlspecialchars($_POST['slug'] ?? '') ?>">
                </div>
                <p class="input-hint"><i class="fas fa-circle-info"></i> Laissez vide pour générer depuis le titre.</p>
              </div>

              <div class="field">
                <label>Résumé <span class="opt">(max 400 car. — affiché sur la liste)</span></label>
                <div class="excerpt-wrap">
                  <textarea name="excerpt" id="excerptInput" maxlength="400"
                            placeholder="Brève description qui apparaîtra dans la liste du blog..."
                            oninput="updateExcerptCount()"><?= htmlspecialchars($_POST['excerpt'] ?? '') ?></textarea>
                  <span class="excerpt-counter" id="excerptCount">0/400</span>
                </div>
              </div>

            </div>
          </div>

          <!-- Éditeur WYSIWYG -->
          <div class="card">
            <div class="card-header">
              <div class="card-icon"><i class="fas fa-file-lines"></i></div>
              <div>
                <h2>Contenu de l'article <span style="color:var(--danger);font-size:0.85em">*</span></h2>
                <p>Éditeur visuel — écrivez comme dans Word</p>
              </div>
            </div>

            <div class="wysiwyg-wrap" style="border-radius:0;border:none;border-top:1px solid var(--border)">

              <!-- ══ BARRE D'OUTILS ══ -->
              <div class="wysiwyg-toolbar" id="toolbar">

                <!-- Historique -->
                <button type="button" class="tb" onclick="cmd('undo')" title="Annuler"><i class="fas fa-rotate-left"></i></button>
                <button type="button" class="tb" onclick="cmd('redo')" title="Rétablir"><i class="fas fa-rotate-right"></i></button>

                <div class="wysiwyg-sep"></div>

                <!-- Titres -->
                <button type="button" class="tb" onclick="formatBlock('H2')" data-cmd="H2" title="Titre 2">H2</button>
                <button type="button" class="tb" onclick="formatBlock('H3')" data-cmd="H3" title="Titre 3">H3</button>
                <button type="button" class="tb" onclick="formatBlock('H4')" data-cmd="H4" title="Titre 4">H4</button>
                <button type="button" class="tb" onclick="formatBlock('P')"  data-cmd="P"  title="Paragraphe"><i class="fas fa-paragraph"></i></button>

                <div class="wysiwyg-sep"></div>

                <!-- Taille de police -->
                <select class="tb-select" id="fontSizeSelect" onchange="setFontSize(this.value)" title="Taille de police">
                  <option value="">Taille</option>
                  <option value="1">Très petit</option>
                  <option value="2">Petit</option>
                  <option value="3">Normal</option>
                  <option value="4">Moyen</option>
                  <option value="5">Grand</option>
                  <option value="6">Très grand</option>
                  <option value="7">Énorme</option>
                </select>

                <div class="wysiwyg-sep"></div>

                <!-- Formatage texte -->
                <button type="button" class="tb" onclick="cmd('bold')"          data-cmd="bold"          title="Gras (Ctrl+B)"><b>B</b></button>
                <button type="button" class="tb" onclick="cmd('italic')"        data-cmd="italic"        title="Italique (Ctrl+I)"><i>I</i></button>
                <button type="button" class="tb" onclick="cmd('underline')"     data-cmd="underline"     title="Souligné (Ctrl+U)"><u>U</u></button>
                <button type="button" class="tb" onclick="cmd('strikeThrough')" data-cmd="strikeThrough" title="Barré"><s>S</s></button>

                <div class="wysiwyg-sep"></div>

                <!-- Couleurs -->
                <label class="tb" title="Couleur du texte" style="cursor:pointer; gap:4px;">
                  <i class="fas fa-font"></i>
                  <input type="color" style="width:0;height:0;opacity:0;position:absolute" id="foreColor"
                         oninput="cmd('foreColor', this.value)">
                  <span style="display:block;width:14px;height:3px;background:currentColor;border-radius:2px"></span>
                </label>
                <label class="tb" title="Surbrillance" style="cursor:pointer; gap:4px;">
                  <i class="fas fa-highlighter"></i>
                  <input type="color" style="width:0;height:0;opacity:0;position:absolute" id="backColor"
                         value="#ffff00" oninput="cmd('hiliteColor', this.value)">
                </label>

                <div class="wysiwyg-sep"></div>

                <!-- Alignement -->
                <button type="button" class="tb" onclick="cmd('justifyLeft')"   data-cmd="justifyLeft"   title="Aligner à gauche"><i class="fas fa-align-left"></i></button>
                <button type="button" class="tb" onclick="cmd('justifyCenter')" data-cmd="justifyCenter" title="Centrer"><i class="fas fa-align-center"></i></button>
                <button type="button" class="tb" onclick="cmd('justifyRight')"  data-cmd="justifyRight"  title="Aligner à droite"><i class="fas fa-align-right"></i></button>
                <button type="button" class="tb" onclick="cmd('justifyFull')"   data-cmd="justifyFull"   title="Justifier"><i class="fas fa-align-justify"></i></button>

                <div class="wysiwyg-sep"></div>

                <!-- Listes -->
                <button type="button" class="tb" onclick="cmd('insertUnorderedList')" data-cmd="insertUnorderedList" title="Liste à puces"><i class="fas fa-list-ul"></i></button>
                <button type="button" class="tb" onclick="cmd('insertOrderedList')"   data-cmd="insertOrderedList"   title="Liste numérotée"><i class="fas fa-list-ol"></i></button>

                <div class="wysiwyg-sep"></div>

                <!-- Indentation -->
                <button type="button" class="tb" onclick="cmd('outdent')" title="Désindenter"><i class="fas fa-outdent"></i></button>
                <button type="button" class="tb" onclick="cmd('indent')"  title="Indenter"><i class="fas fa-indent"></i></button>

                <div class="wysiwyg-sep"></div>

                <!-- Insérer -->
                <button type="button" class="tb" onclick="insertLink()"       title="Insérer un lien"><i class="fas fa-link"></i></button>
                <button type="button" class="tb" onclick="insertImage()"      title="Insérer une image"><i class="fas fa-image"></i></button>
                <button type="button" class="tb" onclick="insertTable()"      title="Insérer un tableau"><i class="fas fa-table"></i></button>
                <button type="button" class="tb" onclick="insertBlockquote()" title="Citation"><i class="fas fa-quote-left"></i></button>
                <button type="button" class="tb" onclick="cmd('insertHorizontalRule')" title="Séparateur"><i class="fas fa-minus"></i></button>

                <div class="wysiwyg-sep"></div>

                <!-- Effacer formatage -->
                <button type="button" class="tb" onclick="cmd('removeFormat')" title="Effacer le formatage"><i class="fas fa-eraser"></i></button>

              </div>

              <!-- Zone éditable -->
              <div class="wysiwyg-editor" id="editor" contenteditable="true"
                   data-placeholder="Commencez à rédiger votre article ici...
&#10;Sélectionnez du texte et utilisez la barre d'outils pour le formater."
                   oninput="syncStats()">
                <?= !empty($_POST['content']) ? $_POST['content'] : '' ?>
              </div>

              <!-- Stats -->
              <div class="word-stats">
                <div>Mots : <b id="wordCount">0</b></div>
                <div>Caractères : <b id="charCount">0</b></div>
                <div>Lecture estimée : <b id="readTime">0</b> min</div>
              </div>

            </div>
          </div>
        </div>

        <!-- ── COLONNE DROITE ── -->
        <div>

          <!-- Publication -->
          <div class="card">
            <div class="card-header">
              <div class="card-icon"><i class="fas fa-rocket"></i></div>
              <div><h2>Publication</h2><p>Statut et enregistrement</p></div>
            </div>
            <div class="card-body">
              <div class="toggle-card">
                <div class="toggle-info">
                  <h3><i class="fas fa-globe" style="color:var(--green)"></i> Publier maintenant</h3>
                  <p>Visible sur le blog public</p>
                </div>
                <label class="toggle-switch">
                  <input type="checkbox" name="is_published" id="publishToggle" checked onchange="updatePill()">
                  <span class="toggle-slider"></span>
                </label>
              </div>
              <button class="btn-submit" type="submit" id="submitBtn">
                <i class="fas fa-rocket"></i> Publier l'article
              </button>
              <button class="btn-draft" type="button" onclick="saveDraft()">
                <i class="fas fa-bookmark"></i> Enregistrer comme brouillon
              </button>
            </div>
          </div>

          <!-- Image de couverture -->
          <div class="card">
            <div class="card-header">
              <div class="card-icon"><i class="fas fa-image"></i></div>
              <div><h2>Image de couverture</h2><p>JPG, PNG ou WEBP — max 5 Mo</p></div>
            </div>
            <div class="card-body">
              <div class="upload-zone" id="uploadZone">
                <input type="file" name="cover" id="coverInput"
                       accept="image/png,image/jpeg,image/webp"
                       onchange="previewFile(this)">
                <div class="upload-icon" id="uploadIcon"><i class="fas fa-cloud-arrow-up"></i></div>
                <div class="upload-title" id="uploadTitle">Cliquez ou glissez une image</div>
                <div class="upload-sub"   id="uploadSub">JPG · PNG · WEBP — max 5 Mo</div>
                <img id="previewImg" src="" alt="Aperçu">
              </div>
              <button type="button" class="remove-img" id="removeImgBtn" onclick="removeImage()">
                <i class="fas fa-trash"></i> Supprimer l'image
              </button>
            </div>
          </div>

          <!-- Conseils -->
          <div class="card">
            <div class="card-header">
              <div class="card-icon"><i class="fas fa-lightbulb"></i></div>
              <div><h2>Conseils de rédaction</h2></div>
            </div>
            <div class="card-body">
              <div class="tip-item"><i class="fas fa-check-circle"></i> Utilisez <b>H2</b> pour les sections principales</div>
              <div class="tip-item"><i class="fas fa-check-circle"></i> Sélectionnez du texte pour le formater rapidement</div>
              <div class="tip-item"><i class="fas fa-check-circle"></i> Le résumé s'affiche dans la liste du blog</div>
              <div class="tip-item"><i class="fas fa-check-circle"></i> Visez 300+ mots pour un bon référencement</div>
              <div class="tip-item"><i class="fas fa-keyboard"></i> <span><b>Ctrl+B</b> gras · <b>Ctrl+I</b> italique · <b>Ctrl+U</b> souligné</span></div>
            </div>
          </div>

        </div>
      </div>
    </form>
  </div>
</div>

<script>
  const editor = document.getElementById('editor');

  /* ─── execCommand wrapper ─── */
  function cmd(command, value = null){
    editor.focus();
    document.execCommand(command, false, value);
    updateToolbarState();
    syncStats();
  }

  /* ─── FormatBlock (titres) ─── */
  function formatBlock(tag){
    editor.focus();
    document.execCommand('formatBlock', false, tag);
    updateToolbarState();
  }

  /* ─── Taille de police ─── */
  function setFontSize(size){
    if(!size) return;
    editor.focus();
    document.execCommand('fontSize', false, size);
    document.getElementById('fontSizeSelect').value = '';
  }

  /* ─── Insérer lien ─── */
  function insertLink(){
    const sel = window.getSelection().toString();
    const url = prompt('URL du lien :', 'https://');
    if(!url) return;
    const txt = sel || prompt('Texte du lien :', url) || url;
    editor.focus();
    if(sel) document.execCommand('createLink', false, url);
    else    document.execCommand('insertHTML', false, `<a href="${url}" target="_blank" rel="noopener">${txt}</a>`);
  }

  /* ─── Insérer image ─── */
  function insertImage(){
    const url = prompt('URL de l\'image :', 'https://');
    if(!url) return;
    const alt = prompt('Texte alternatif (accessibility) :', '') || '';
    editor.focus();
    document.execCommand('insertHTML', false,
      `<img src="${url}" alt="${alt}" style="max-width:100%;border-radius:8px;display:block;margin:8px 0">`);
  }

  /* ─── Insérer tableau ─── */
  function insertTable(){
    const rows = parseInt(prompt('Nombre de lignes :', '3')) || 3;
    const cols = parseInt(prompt('Nombre de colonnes :', '3')) || 3;
    let html = '<table style="width:100%;border-collapse:collapse;margin:14px 0"><thead><tr>';
    for(let c = 0; c < cols; c++) html += `<th style="background:#006633;color:#fff;padding:10px 14px;text-align:left">En-tête ${c+1}</th>`;
    html += '</tr></thead><tbody>';
    for(let r = 0; r < rows; r++){
      html += '<tr>';
      for(let c = 0; c < cols; c++)
        html += `<td style="padding:9px 14px;border-bottom:1px solid #d0e4d8">Cellule</td>`;
      html += '</tr>';
    }
    html += '</tbody></table><p><br></p>';
    editor.focus();
    document.execCommand('insertHTML', false, html);
  }

  /* ─── Insérer citation ─── */
  function insertBlockquote(){
    editor.focus();
    document.execCommand('insertHTML', false,
      '<blockquote style="border-left:4px solid #c8a84b;background:#e8f5ee;padding:12px 18px;border-radius:0 8px 8px 0;color:#6b7c72;font-style:italic;margin:16px 0">Votre citation ici...</blockquote><p><br></p>');
  }

  /* ─── Sync stats ─── */
  function syncStats(){
    const text  = editor.innerText || '';
    const words = text.trim() === '' ? 0 : text.trim().split(/\s+/).filter(w=>w.length).length;
    const chars = text.replace(/\s/g,'').length;
    document.getElementById('wordCount').textContent = words;
    document.getElementById('charCount').textContent = chars;
    document.getElementById('readTime').textContent  = Math.max(1, Math.round(words / 200));
  }

  /* ─── Mise à jour état boutons toolbar ─── */
  function updateToolbarState(){
    const cmds = ['bold','italic','underline','strikeThrough','justifyLeft','justifyCenter','justifyRight','justifyFull','insertUnorderedList','insertOrderedList'];
    cmds.forEach(c => {
      const btn = document.querySelector(`.tb[data-cmd="${c}"]`);
      if(btn) btn.classList.toggle('active', document.queryCommandState(c));
    });
    // Highlight formatBlock actif
    ['H2','H3','H4','P'].forEach(tag => {
      const btn = document.querySelector(`.tb[data-cmd="${tag}"]`);
      if(btn) btn.classList.toggle('active', document.queryCommandValue('formatBlock').toUpperCase() === tag);
    });
  }

  editor.addEventListener('keyup',   updateToolbarState);
  editor.addEventListener('mouseup', updateToolbarState);
  editor.addEventListener('click',   updateToolbarState);

  /* ─── Auto-slug ─── */
  function autoSlug(){
    const v = document.getElementById('titleInput').value;
    const s = v.toLowerCase().normalize('NFD')
      .replace(/[\u0300-\u036f]/g,'')
      .replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'');
    document.getElementById('slugInput').value = s;
  }

  /* ─── Excerpt counter ─── */
  function updateExcerptCount(){
    const el  = document.getElementById('excerptInput');
    const cnt = document.getElementById('excerptCount');
    const len = el.value.length;
    cnt.textContent = len + '/400';
    cnt.className   = 'excerpt-counter' + (len > 380 ? ' over' : len > 300 ? ' warn' : '');
  }

  /* ─── Statut pill ─── */
  function updatePill(){
    const pub  = document.getElementById('publishToggle').checked;
    const pill = document.getElementById('statusPill');
    const btn  = document.getElementById('submitBtn');
    pill.innerHTML = pub
      ? '<div class="status-dot"></div> Prêt à publier'
      : '<div class="status-dot" style="background:var(--gold)"></div> Brouillon';
    btn.innerHTML  = pub
      ? '<i class="fas fa-rocket"></i> Publier l\'article'
      : '<i class="fas fa-floppy-disk"></i> Enregistrer le brouillon';
  }

  /* ─── Brouillon rapide ─── */
  function saveDraft(){
    document.getElementById('publishToggle').checked = false;
    updatePill();
    document.getElementById('postForm').requestSubmit();
  }

  /* ─── Upload cover ─── */
  function previewFile(input){
    const file = input.files[0];
    if(!file) return;
    if(file.size > 5*1024*1024){ alert('Image trop lourde (max 5 Mo).'); input.value=''; return; }
    const img = document.getElementById('previewImg');
    img.src = URL.createObjectURL(file); img.style.display = 'block';
    document.getElementById('uploadIcon').style.display  = 'none';
    document.getElementById('uploadTitle').style.display = 'none';
    document.getElementById('uploadSub').style.display   = 'none';
    document.getElementById('removeImgBtn').style.display = 'block';
  }
  function removeImage(){
    document.getElementById('coverInput').value = '';
    document.getElementById('previewImg').style.display   = 'none';
    document.getElementById('uploadIcon').style.display   = 'flex';
    document.getElementById('uploadTitle').style.display  = 'block';
    document.getElementById('uploadSub').style.display    = 'block';
    document.getElementById('removeImgBtn').style.display = 'none';
  }

  /* ─── Drag & drop upload ─── */
  const zone = document.getElementById('uploadZone');
  zone.addEventListener('dragover',  e => { e.preventDefault(); zone.classList.add('dragover'); });
  zone.addEventListener('dragleave', ()=> zone.classList.remove('dragover'));
  zone.addEventListener('drop', e => {
    e.preventDefault(); zone.classList.remove('dragover');
    const f = e.dataTransfer.files[0];
    if(f){ document.getElementById('coverInput').files = e.dataTransfer.files; previewFile({files:[f]}); }
  });

  /* ─── Soumettre : injecter HTML dans le champ caché ─── */
  document.getElementById('postForm').addEventListener('submit', function(e){
    const html = editor.innerHTML.trim();
    if(!html || editor.innerText.trim() === ''){
      e.preventDefault();
      alert('Le contenu de l\'article est obligatoire.');
      editor.focus(); return;
    }
    document.getElementById('contentHidden').value = html;
    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enregistrement...';
    btn.disabled  = true;
  });

  /* ─── Init ─── */
  syncStats();
  updateExcerptCount();
  updateToolbarState();
</script>
</body>
</html>