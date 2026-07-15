<?php
require __DIR__ . "/db.php";

// Sécurité : slug valide uniquement
$slug = preg_replace('/[^a-z0-9\-]/', '', strtolower(trim($_GET['slug'] ?? '')));

if($slug === ''){
  http_response_code(400);
  header("Location: index.php"); exit;
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE slug = ? AND is_published = 1 LIMIT 1");
$stmt->execute([$slug]);
$post = $stmt->fetch();

if(!$post){
  http_response_code(404);
  $notFound = true;
}

// Articles suivant / précédent
$prev = $next = null;
if(!isset($notFound)){
  $prev = $pdo->prepare("SELECT title,slug FROM posts WHERE is_published=1 AND created_at < ? ORDER BY created_at DESC LIMIT 1");
  $prev->execute([$post['created_at']]);
  $prev = $prev->fetch();

  $next = $pdo->prepare("SELECT title,slug FROM posts WHERE is_published=1 AND created_at > ? ORDER BY created_at ASC LIMIT 1");
  $next->execute([$post['created_at']]);
  $next = $next->fetch();

  // Temps de lecture estimé
  $plainText  = strip_tags($post['content']);
  $wordCount  = str_word_count($plainText);
  $readTime   = max(1, round($wordCount / 200));

  // Meta description
  $metaDesc = !empty($post['excerpt'])
    ? $post['excerpt']
    : mb_substr($plainText, 0, 160);
}

$pageTitle = isset($notFound) ? "Article introuvable" : htmlspecialchars($post['title']);
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= $pageTitle ?> — ChemBlog</title>
  <?php if(!isset($notFound)): ?>
  <meta name="description" content="<?= htmlspecialchars($metaDesc) ?>">
  <meta property="og:title"       content="<?= $pageTitle ?>">
  <meta property="og:description" content="<?= htmlspecialchars($metaDesc) ?>">
  <?php if(!empty($post['cover_image'])): ?>
  <meta property="og:image" content="uploads/<?= htmlspecialchars($post['cover_image']) ?>">
  <?php endif; ?>
  <?php endif; ?>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=Merriweather:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    /* ===== VARIABLES ===== */
    :root {
      --green:       #006633;
      --green-dk:    #004d26;
      --green-md:    #00803f;
      --green-light: #e8f5ee;
      --gold:        #c8a84b;
      --bg:          #f2f5f8;
      --white:       #ffffff;
      --text:        #1a1a2e;
      --muted:       #6b7c72;
      --border:      #d0e4d8;
      --shadow:      0 4px 20px rgba(0,0,0,0.10);
      --radius:      12px;
      --transition:  0.3s ease;
    }

    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior:smooth; }
    body {
      font-family:'Inter', sans-serif;
      background: var(--bg);
      color: var(--text);
      line-height: 1.7;
    }
    a { text-decoration:none; color:inherit; }
    img { max-width:100%; display:block; }

    /* ===== HEADER ===== */
    .site-header {
      background: var(--white);
      border-bottom: 3px solid var(--green);
      display: flex; flex-direction:row;
      justify-content:center; align-items:center;
      padding: 12px 20px;
      position: relative; z-index:100;
      box-shadow: var(--shadow);
      gap: 400px;
    }
    .site-logo  { max-height:70px; width:auto; display:block; flex-shrink:0; }
    .site-logo2 { max-height:55px; width:auto; display:block; flex-shrink:0; }

    /* ===== NAV ===== */
    .main-nav {
      background: var(--green);
      border-bottom: 3px solid var(--gold);
      position: sticky; top:0; z-index:99;
    }
    .nav-inner { display:flex; justify-content:center; }
    .nav-list  { display:flex; justify-content:center; list-style:none; flex-wrap:wrap; }
    .nav-list a {
      display:flex; align-items:center; gap:7px;
      padding:13px 18px; color:#fff;
      font-size:0.85rem; font-weight:600;
      border-bottom:3px solid transparent;
      transition:var(--transition);
    }
    .nav-list a:hover, .nav-list a.active {
      background:rgba(0,0,0,0.15);
      border-bottom-color:var(--gold);
    }
    .nav-toggle {
      display:none; background:none; border:none;
      color:#fff; font-size:1.4rem; cursor:pointer; padding:12px 18px;
    }

    /* ===== PROGRESS BAR ===== */
    .reading-progress {
      position: fixed; top:0; left:0; height:3px; width:0%;
      background: linear-gradient(90deg, var(--green), var(--gold));
      z-index:999; transition:width 0.1s linear;
    }

    /* ===== HERO IMAGE ===== */
    .post-hero {
      position: relative; height: 420px; overflow:hidden;
      background: var(--green-dk);
    }
    .post-hero img {
      width:100%; height:100%; object-fit:cover;
      filter:brightness(0.65);
    }
    .post-hero-overlay {
      position: absolute; inset:0;
      display:flex; flex-direction:column;
      justify-content:flex-end;
      padding: 40px 60px;
      background: linear-gradient(to top, rgba(0,40,20,0.85) 0%, transparent 60%);
    }
    .post-hero-overlay .badge-wrap { margin-bottom:12px; }
    .badge {
      display:inline-flex; align-items:center; gap:6px;
      background:var(--gold); color:var(--green-dk);
      border-radius:6px; padding:5px 12px;
      font-size:0.75rem; font-weight:700;
      text-transform:uppercase; letter-spacing:0.06em;
    }
    .post-hero-overlay h1 {
      font-size: clamp(1.6rem, 3.5vw, 2.6rem);
      font-weight:800; color:#fff;
      line-height:1.25; margin-bottom:14px;
      text-shadow:0 2px 12px rgba(0,0,0,0.4);
    }
    .post-meta-hero {
      display:flex; align-items:center; gap:20px;
      flex-wrap:wrap;
    }
    .post-meta-hero .meta-item {
      display:flex; align-items:center; gap:7px;
      color:rgba(255,255,255,0.8); font-size:0.85rem;
    }
    .post-meta-hero .meta-item i { color:var(--gold); font-size:0.9rem; }

    /* Hero sans image */
    .post-hero-text {
      background: linear-gradient(135deg, var(--green-dk) 0%, var(--green) 100%);
      padding: 64px 60px 50px;
      position:relative; overflow:hidden;
    }
    .post-hero-text::before {
      content:''; position:absolute; inset:0;
      background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
    }
    .post-hero-text .badge { margin-bottom:14px; display:inline-flex; }
    .post-hero-text h1 {
      font-size: clamp(1.6rem, 3.5vw, 2.6rem);
      font-weight:800; color:#fff;
      line-height:1.25; margin-bottom:16px;
    }
    .post-meta-hero.light .meta-item { color:rgba(255,255,255,0.75); }

    /* ===== LAYOUT ===== */
    .page-wrap {
      max-width:1100px; margin:0 auto;
      display:grid; grid-template-columns:1fr 280px;
      gap:32px; padding:44px 24px 80px;
      align-items:start;
    }

    /* ===== ARTICLE ===== */
    .article-card {
      background:var(--white); border:1px solid var(--border);
      border-radius:var(--radius); overflow:hidden;
      box-shadow:var(--shadow);
    }
    .article-body {
      padding:40px 48px;
      font-family:'Merriweather', Georgia, serif;
      font-size:1.05rem; line-height:1.9; color:#333;
    }

    /* Styles typographiques du contenu */
    .article-body h1,
    .article-body h2,
    .article-body h3,
    .article-body h4 {
      font-family:'Inter', sans-serif;
      color:var(--green); margin:32px 0 14px;
      line-height:1.3; font-weight:800;
    }
    .article-body h2 { font-size:1.45rem; padding-bottom:10px; border-bottom:2px solid var(--green-light); }
    .article-body h3 { font-size:1.2rem; }
    .article-body h4 { font-size:1rem; color:var(--green-dk); }
    .article-body p  { margin-bottom:20px; }
    .article-body p:first-child::first-letter {
      font-size:3.2rem; font-weight:800; float:left;
      line-height:0.85; margin:4px 10px 0 0;
      color:var(--green); font-family:'Inter',sans-serif;
    }
    .article-body a {
      color:var(--green); text-decoration:underline;
      text-decoration-color:rgba(0,102,51,0.3);
      transition:var(--transition);
    }
    .article-body a:hover { text-decoration-color:var(--green); }
    .article-body ul,
    .article-body ol { margin:0 0 20px 28px; }
    .article-body li { margin-bottom:8px; }
    .article-body blockquote {
      border-left:4px solid var(--gold);
      background:var(--green-light);
      padding:16px 22px; border-radius:0 10px 10px 0;
      margin:24px 0; color:var(--muted);
      font-style:italic;
    }
    .article-body blockquote::before {
      content:'\201C'; font-size:2.5rem; color:var(--gold);
      line-height:0; vertical-align:-0.6em; margin-right:6px;
    }
    .article-body code {
      background:var(--green-light); color:var(--green-dk);
      padding:2px 7px; border-radius:5px;
      font-family:'Cascadia Code','Consolas',monospace;
      font-size:0.88em;
    }
    .article-body pre {
      background:#1a1a2e; color:#e8eaf6;
      border-radius:10px; padding:20px 24px;
      overflow-x:auto; margin:20px 0; font-size:0.88rem;
      border-left:4px solid var(--gold);
    }
    .article-body pre code { background:none; color:inherit; padding:0; }
    .article-body img {
      width:100%; border-radius:10px;
      margin:24px 0; box-shadow:0 6px 24px rgba(0,0,0,0.12);
    }
    .article-body table {
      width:100%; border-collapse:collapse; margin:20px 0;
      font-size:0.9rem;
    }
    .article-body table th {
      background:var(--green); color:#fff;
      padding:12px 16px; text-align:left; font-weight:700;
    }
    .article-body table td {
      padding:11px 16px; border-bottom:1px solid var(--border);
    }
    .article-body table tr:nth-child(even) td { background:var(--green-light); }
    .article-body hr {
      border:none; border-top:2px solid var(--border);
      margin:32px 0;
    }

    /* ===== FOOTER ARTICLE (tags, partage) ===== */
    .article-footer {
      padding:24px 40px;
      border-top:2px solid var(--green-light);
      display:flex; align-items:center; justify-content:space-between;
      flex-wrap:wrap; gap:16px;
    }
    .share-label { font-size:0.82rem; font-weight:700; color:var(--muted); margin-right:8px; }
    .share-btns  { display:flex; gap:10px; }
    .share-btn {
      display:inline-flex; align-items:center; gap:7px;
      padding:8px 16px; border-radius:8px;
      font-size:0.82rem; font-weight:700;
      cursor:pointer; border:none; transition:var(--transition);
    }
    .share-btn.copy   { background:var(--green-light); color:var(--green); }
    .share-btn.copy:hover { background:var(--green); color:#fff; }
    .share-btn.twitter { background:#e8f4fd; color:#1d9bf0; }
    .share-btn.twitter:hover { background:#1d9bf0; color:#fff; }
    .copy-feedback {
      font-size:0.78rem; color:var(--green); font-weight:600;
      display:none; align-items:center; gap:5px;
    }

    /* ===== NAV ARTICLES PREV/NEXT ===== */
    .post-nav {
      display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:20px;
    }
    .post-nav-item {
      background:var(--white); border:1px solid var(--border);
      border-radius:var(--radius); padding:18px 20px;
      display:flex; flex-direction:column; gap:6px;
      transition:var(--transition); box-shadow:var(--shadow);
    }
    .post-nav-item:hover {
      border-color:var(--green);
      transform:translateY(-3px);
      box-shadow:0 8px 24px rgba(0,102,51,0.12);
    }
    .post-nav-item.next { text-align:right; align-items:flex-end; }
    .nav-dir {
      font-size:0.72rem; font-weight:700; text-transform:uppercase;
      letter-spacing:0.08em; color:var(--muted);
      display:flex; align-items:center; gap:6px;
    }
    .nav-dir i { color:var(--gold); }
    .nav-title {
      font-size:0.88rem; font-weight:700; color:var(--text);
      line-height:1.4; display:-webkit-box;
      -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
    }
    .post-nav-placeholder {
      background:var(--green-light); border:1px dashed var(--border);
      border-radius:var(--radius); padding:18px 20px;
      display:flex; align-items:center; justify-content:center;
      color:var(--muted); font-size:0.82rem;
    }

    /* ===== SIDEBAR ===== */
    .sidebar-col { display:flex; flex-direction:column; gap:20px; }

    .widget {
      background:var(--white); border:1px solid var(--border);
      border-radius:var(--radius); overflow:hidden;
      box-shadow:var(--shadow);
    }
    .widget-header {
      background:var(--green); color:#fff;
      padding:13px 18px;
      display:flex; align-items:center; gap:9px;
      font-size:0.85rem; font-weight:700;
    }
    .widget-header i { color:var(--gold); }
    .widget-body { padding:18px; }

    /* Widget info article */
    .info-list { list-style:none; display:flex; flex-direction:column; gap:12px; }
    .info-item {
      display:flex; align-items:flex-start; gap:12px;
      font-size:0.85rem; padding-bottom:12px;
      border-bottom:1px solid var(--border);
    }
    .info-item:last-child { border-bottom:none; padding-bottom:0; }
    .info-icon {
      width:32px; height:32px; border-radius:8px;
      background:var(--green-light); color:var(--green);
      display:flex; align-items:center; justify-content:center;
      font-size:0.85rem; flex-shrink:0;
    }
    .info-label { font-size:0.72rem; color:var(--muted); font-weight:600; text-transform:uppercase; letter-spacing:0.04em; }
    .info-value { font-weight:700; color:var(--text); margin-top:2px; }

    /* Widget TOC */
    #toc-list { list-style:none; display:flex; flex-direction:column; gap:4px; }
    #toc-list li a {
      display:block; padding:7px 10px; border-radius:7px;
      font-size:0.82rem; color:var(--muted); transition:var(--transition);
      border-left:2px solid transparent;
    }
    #toc-list li a:hover,
    #toc-list li a.toc-active {
      background:var(--green-light); color:var(--green);
      border-left-color:var(--green);
    }
    #toc-list li.h3 a { padding-left:22px; font-size:0.78rem; }
    .toc-empty { font-size:0.82rem; color:var(--muted); text-align:center; padding:8px 0; }

    /* Widget retour */
    .btn-back-widget {
      display:flex; align-items:center; justify-content:center; gap:9px;
      width:100%; background:var(--green); color:#fff;
      border-radius:9px; padding:11px;
      font-weight:700; font-size:0.88rem;
      transition:var(--transition);
    }
    .btn-back-widget:hover { background:var(--green-dk); transform:translateY(-2px); box-shadow:0 6px 18px rgba(0,102,51,0.25); }

    /* ===== 404 ===== */
    .not-found {
      text-align:center; padding:100px 24px;
    }
    .not-found .icon { font-size:5rem; margin-bottom:20px; }
    .not-found h1 { font-size:2rem; color:var(--green); margin-bottom:12px; }
    .not-found p  { color:var(--muted); margin-bottom:28px; }
    .btn-green {
      display:inline-flex; align-items:center; gap:8px;
      background:var(--green); color:#fff; padding:12px 24px;
      border-radius:10px; font-weight:700; transition:var(--transition);
    }
    .btn-green:hover { background:var(--green-dk); transform:translateY(-2px); }

    /* ===== STATS (même style site) ===== */
    .stats-section {
      background:var(--green); padding:44px 20px;
      display:flex; justify-content:center; gap:40px; flex-wrap:wrap;
    }
    .stat-card          { text-align:center; color:#fff; }
    .stat-card .number  { font-size:2.2rem; font-weight:800; color:var(--gold); }
    .stat-card .label   { font-size:0.82rem; opacity:0.9; margin-top:4px; }

    /* ===== FOOTER ===== */
    footer {
      background:#0d1a12; color:#94a3b8;
      text-align:center; padding:22px 20px; font-size:0.78rem;
    }
    footer span { color:var(--gold); }

    /* ===== SCROLL TOP ===== */
    .scroll-top {
      position:fixed; bottom:28px; right:28px;
      background:var(--green); color:#fff; border:none;
      width:44px; height:44px; border-radius:50%;
      font-size:1rem; cursor:pointer;
      box-shadow:0 4px 14px rgba(0,0,0,0.25);
      opacity:0; pointer-events:none;
      transition:var(--transition); z-index:200;
    }
    .scroll-top.visible { opacity:1; pointer-events:auto; }
    .scroll-top:hover   { background:var(--green-dk); transform:translateY(-3px); }

    /* ===== RESPONSIVE ===== */
    @media(max-width:900px){
      .page-wrap { grid-template-columns:1fr; }
      .sidebar-col { order:2; }
      .post-hero-overlay { padding:28px 28px; }
      .post-hero-text { padding:44px 28px 36px; }
      .article-body   { padding:28px 24px; }
      .article-footer { padding:18px 24px; }
    }
    @media(max-width:600px){
      .site-header { padding:10px 14px; gap:24px; }
      .site-logo  { max-height:52px; }
      .site-logo2 { max-height:42px; }
      .nav-toggle { display:block; width:100%; text-align:left; }
      .nav-inner  { display:none; flex-direction:column; width:100%; }
      .nav-inner.open { display:flex; }
      .nav-list   { flex-direction:column; width:100%; }
      .nav-list li { width:100%; }
      .nav-list a { padding:14px 22px; border-bottom:1px solid rgba(255,255,255,0.08); font-size:0.95rem; }
      .post-hero  { height:250px; }
      .post-hero-overlay { padding:16px 18px; }
      .post-hero-overlay h1 { font-size:1.3rem; }
      .post-hero-text { padding:36px 18px 28px; }
      .post-hero-text h1 { font-size:1.4rem; }
      .page-wrap  { padding:24px 14px 60px; }
      .article-body { padding:22px 18px; font-size:0.97rem; }
      .post-nav   { grid-template-columns:1fr; }
      .stats-section { display:grid; grid-template-columns:1fr 1fr; gap:20px; padding:32px 16px; }
      footer { font-size:0.72rem; }
      .scroll-top { bottom:16px; right:16px; width:38px; height:38px; }
    }
  </style>
</head>
<body>

<!-- Barre de progression lecture -->
<div class="reading-progress" id="readingProgress"></div>

<!-- ===== HEADER ===== -->
<header class="site-header">
  <img src="../images/logo1.png" alt="Logo du Centre" class="site-logo"/>

</header>

<!-- ===== NAV ===== -->
<nav class="main-nav" aria-label="Navigation principale">
  <button class="nav-toggle" aria-expanded="false" aria-controls="nav-inner">
    <i class="fas fa-bars"></i>
  </button>
  <div class="nav-inner" id="nav-inner">
    <ul class="nav-list">
      <li><a href="../index.html"      ><i class="fas fa-house"></i>        Accueil</a></li>
      <li><a href="../prodchimie.html" ><i class="fas fa-flask"></i>        FDS Produits Chimiques</a></li>
      <li><a href="../gestmat.html"    ><i class="fas fa-microscope"></i>   Matériels</a></li>
      <li><a href="../securite.html"   ><i class="fas fa-shield-halved"></i> Sécurité</a></li>
      <li><a href="../dechets.html"    ><i class="fas fa-recycle"></i>      Déchets</a></li>
      <li><a href="index.php" class="active"><i class="fas fa-newspaper"></i> Blog</a></li>
    </ul>
  </div>
</nav>

<?php if(isset($notFound)): ?>
<!-- ===== 404 ===== -->
<div class="not-found">
  <div class="icon">🔬</div>
  <h1>Article introuvable</h1>
  <p>Cet article n'existe pas ou a été supprimé.</p>
  <a class="btn-green" href="index.php"><i class="fas fa-arrow-left"></i> Retour au blog</a>
</div>

<?php else: ?>

<!-- ===== HERO ===== -->
<?php if(!empty($post['cover_image'])): ?>
<div class="post-hero">
  <img src="uploads/<?= htmlspecialchars($post['cover_image']) ?>"
       alt="<?= htmlspecialchars($post['title']) ?>">
  <div class="post-hero-overlay">
    <div class="badge-wrap">
      <span class="badge"><i class="fas fa-flask"></i> Article ChemBlog</span>
    </div>
    <h1><?= htmlspecialchars($post['title']) ?></h1>
    <div class="post-meta-hero">
      <span class="meta-item"><i class="fas fa-calendar-days"></i> <?= date("d M Y", strtotime($post['created_at'])) ?></span>
      <span class="meta-item"><i class="fas fa-clock"></i> <?= $readTime ?> min de lecture</span>
      <span class="meta-item"><i class="fas fa-align-left"></i> <?= number_format($wordCount) ?> mots</span>
    </div>
  </div>
</div>
<?php else: ?>
<div class="post-hero-text">
  <span class="badge"><i class="fas fa-flask"></i> Article ChemBlog</span>
  <h1><?= htmlspecialchars($post['title']) ?></h1>
  <div class="post-meta-hero light">
    <span class="meta-item"><i class="fas fa-calendar-days"></i> <?= date("d M Y", strtotime($post['created_at'])) ?></span>
    <span class="meta-item"><i class="fas fa-clock"></i> <?= $readTime ?> min de lecture</span>
    <span class="meta-item"><i class="fas fa-align-left"></i> <?= number_format($wordCount) ?> mots</span>
  </div>
</div>
<?php endif; ?>

<!-- ===== PAGE WRAP ===== -->
<div class="page-wrap">

  <!-- COLONNE PRINCIPALE -->
  <main>

    <!-- Article -->
    <article class="article-card" id="articleTop">
      <div class="article-body" id="articleBody">
        <?= $post['content'] ?>
      </div>

      <!-- Footer article -->
      <div class="article-footer">
        <div style="display:flex;align-items:center;gap:6px">
          <span class="share-label">Partager :</span>
          <div class="share-btns">
            <button class="share-btn copy" onclick="copyLink()">
              <i class="fas fa-link"></i> Copier le lien
            </button>
            <a class="share-btn twitter"
               href="https://twitter.com/intent/tweet?text=<?= urlencode($post['title']) ?>&url=<?= urlencode('http://'.$_SERVER['HTTP_HOST'].$_SERVER['REQUEST_URI']) ?>"
               target="_blank" rel="noopener">
              <i class="fab fa-x-twitter"></i> Partager
            </a>
          </div>
        </div>
        <div class="copy-feedback" id="copyFeedback">
          <i class="fas fa-check-circle"></i> Lien copié !
        </div>
        <div style="font-size:0.8rem;color:var(--muted)">
          Publié le <?= date("d/m/Y à H\hi", strtotime($post['created_at'])) ?>
        </div>
      </div>
    </article>

    <!-- Nav prev/next -->
    <div class="post-nav">
      <?php if($prev): ?>
      <a class="post-nav-item" href="post.php?slug=<?= htmlspecialchars($prev['slug']) ?>">
        <span class="nav-dir"><i class="fas fa-arrow-left"></i> Article précédent</span>
        <span class="nav-title"><?= htmlspecialchars($prev['title']) ?></span>
      </a>
      <?php else: ?>
      <div class="post-nav-placeholder"><i class="fas fa-flag"></i> Premier article</div>
      <?php endif; ?>

      <?php if($next): ?>
      <a class="post-nav-item next" href="post.php?slug=<?= htmlspecialchars($next['slug']) ?>">
        <span class="nav-dir">Article suivant <i class="fas fa-arrow-right"></i></span>
        <span class="nav-title"><?= htmlspecialchars($next['title']) ?></span>
      </a>
      <?php else: ?>
      <div class="post-nav-placeholder" style="justify-content:flex-end"><i class="fas fa-flag-checkered"></i> Dernier article</div>
      <?php endif; ?>
    </div>

  </main>

  <!-- SIDEBAR -->
  <aside class="sidebar-col">

    <!-- Retour au blog -->
    <div class="widget">
      <div class="widget-body" style="padding:14px">
        <a class="btn-back-widget" href="index.php">
          <i class="fas fa-arrow-left"></i> Retour au blog
        </a>
      </div>
    </div>

    <!-- Infos article -->
    <div class="widget">
      <div class="widget-header"><i class="fas fa-circle-info"></i> À propos de cet article</div>
      <div class="widget-body">
        <ul class="info-list">
          <li class="info-item">
            <div class="info-icon"><i class="fas fa-calendar-days"></i></div>
            <div>
              <div class="info-label">Date de publication</div>
              <div class="info-value"><?= date("d M Y", strtotime($post['created_at'])) ?></div>
            </div>
          </li>
          <li class="info-item">
            <div class="info-icon"><i class="fas fa-clock"></i></div>
            <div>
              <div class="info-label">Temps de lecture</div>
              <div class="info-value"><?= $readTime ?> min environ</div>
            </div>
          </li>
          <li class="info-item">
            <div class="info-icon"><i class="fas fa-align-left"></i></div>
            <div>
              <div class="info-label">Nombre de mots</div>
              <div class="info-value"><?= number_format($wordCount) ?> mots</div>
            </div>
          </li>
          <?php if(!empty($post['updated_at']) && $post['updated_at'] !== $post['created_at']): ?>
          <li class="info-item">
            <div class="info-icon"><i class="fas fa-pen"></i></div>
            <div>
              <div class="info-label">Dernière mise à jour</div>
              <div class="info-value"><?= date("d M Y", strtotime($post['updated_at'])) ?></div>
            </div>
          </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>

    <!-- Table des matières -->
    <div class="widget">
      <div class="widget-header"><i class="fas fa-list"></i> Table des matières</div>
      <div class="widget-body">
        <ul id="toc-list"><li class="toc-empty">Génération...</li></ul>
      </div>
    </div>

  </aside>
</div>

<!-- ===== STATS ===== -->
<section class="stats-section">
  <div class="stat-card">
    <div class="number"><?= number_format($wordCount) ?></div>
    <div class="label"><i class="fas fa-align-left"></i> Mots dans cet article</div>
  </div>
  <div class="stat-card">
    <div class="number"><?= $readTime ?> min</div>
    <div class="label"><i class="fas fa-clock"></i> Temps de lecture</div>
  </div>
  <div class="stat-card">
    <div class="number">200+</div>
    <div class="label"><i class="fas fa-flask"></i> Produits référencés</div>
  </div>
  <div class="stat-card">
    <div class="number">24/7</div>
    <div class="label"><i class="fas fa-globe"></i> Disponibilité</div>
  </div>
</section>

<?php endif; ?>

<!-- ===== FOOTER ===== -->
<footer>© 2026 — <span>Gestion Numérique du Laboratoire</span> — Maroc</footer>

<button class="scroll-top" id="scrollTop" aria-label="Retour en haut">
  <i class="fas fa-arrow-up"></i>
</button>

<script>
  /* ── Barre de progression lecture ── */
  const progressBar = document.getElementById('readingProgress');
  window.addEventListener('scroll', () => {
    const body   = document.body;
    const html   = document.documentElement;
    const total  = Math.max(body.scrollHeight, html.scrollHeight) - html.clientHeight;
    const pct    = total > 0 ? (window.scrollY / total) * 100 : 0;
    progressBar.style.width = pct + '%';
  });

  /* ── Table des matières ── */
  function buildTOC(){
    const headings = document.querySelectorAll('#articleBody h2, #articleBody h3');
    const list     = document.getElementById('toc-list');
    if(!headings.length){ list.innerHTML = '<li class="toc-empty">Aucun titre trouvé</li>'; return; }
    list.innerHTML = '';
    headings.forEach((h, i) => {
      const id  = 'heading-' + i;
      h.id      = id;
      const li  = document.createElement('li');
      li.className = h.tagName === 'H3' ? 'h3' : '';
      li.innerHTML = `<a href="#${id}">${h.textContent}</a>`;
      list.appendChild(li);
    });
    // Highlight actif au scroll
    const observer = new IntersectionObserver(entries => {
      entries.forEach(e => {
        const link = list.querySelector(`a[href="#${e.target.id}"]`);
        if(link) link.classList.toggle('toc-active', e.isIntersecting);
      });
    }, { rootMargin:'-20% 0px -70% 0px' });
    headings.forEach(h => observer.observe(h));
  }
  buildTOC();

  /* ── Copier le lien ── */
  function copyLink(){
    navigator.clipboard.writeText(window.location.href).then(() => {
      const fb = document.getElementById('copyFeedback');
      fb.style.display = 'flex';
      setTimeout(() => fb.style.display = 'none', 2500);
    });
  }

  /* ── Menu hamburger ── */
  const toggle   = document.querySelector('.nav-toggle');
  const navInner = document.getElementById('nav-inner');
  if(toggle) toggle.addEventListener('click', () => {
    const open = navInner.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open);
    toggle.querySelector('i').className = open ? 'fas fa-xmark' : 'fas fa-bars';
  });

  /* ── Scroll to top ── */
  const scrollBtn = document.getElementById('scrollTop');
  window.addEventListener('scroll', () => {
    scrollBtn.classList.toggle('visible', window.scrollY > 400);
  });
  scrollBtn.addEventListener('click', () => window.scrollTo({ top:0, behavior:'smooth' }));
</script>

</body>
</html>
