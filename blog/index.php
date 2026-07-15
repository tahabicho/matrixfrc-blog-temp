<?php
require __DIR__ . "/db.php";

// Récupère les posts avec infos supplémentaires
$posts = $pdo->query("
  SELECT id, title, slug, excerpt, cover_image, created_at,
         CHAR_LENGTH(content) as content_len
  FROM posts
  WHERE is_published = 1
  ORDER BY created_at DESC
")->fetchAll();

// Calcul temps de lecture estimé pour chaque post
foreach($posts as &$p){
  $words        = str_word_count(strip_tags($p['excerpt'] ?? '')) + intval($p['content_len'] / 5);
  $p['read_time'] = max(1, round($words / 200));
}
unset($p);

$total = count($posts);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- SEO Meta Tags -->
    <title>Blog - Team Matrix #11098 - Morocco</title>
    <meta name="description" content="Team Matrix #11098 — Morocco's first FIRST Robotics Competition team. Designing, building, and programming robots to compete on the global stage.">
    <meta name="keywords" content="Team Matrix, 11098, FRC, FIRST Robotics, Morocco, Robotics, REBUILT 2026">

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Blog | Team Matrix #11098 — Morocco's First FRC Team">
    <meta property="og:description" content="Morocco's first FRC team — FIRST® AGE™ REBUILT™ 2026 Season">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="favicon.png">

    <!-- Stylesheets & Fonts -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Rajdhani:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/index.css">

    <style>
        /* ===== VARIABLES ===== */
        :root {
          --navy:        #0b1e39;
          --navy-dk:     #071527;
          --blue:        #1461d1;
          --blue-light:  #e9f1fc;
          --accent:      #ff6a00;
          --bg:          #f2f5f8;
          --white:       #ffffff;
          --text:        #1a1a2e;
          --muted:       #6b7280;
          --border:      #dbe4ee;
          --shadow:      0 4px 20px rgba(0,0,0,0.10);
          --radius:      14px;
          --transition:  0.3s ease;
        }

        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        html { scroll-behavior:smooth; }
        body { font-family:'Inter',sans-serif; background:var(--bg); color:var(--text); line-height:1.6; }
        a    { text-decoration:none; color:inherit; }
        img  { max-width:100%; display:block; }
        h1, h2, .section-title, .stat-card .number { font-family:'Rajdhani', 'Inter', sans-serif; }

        /* ===== HEADER ===== */
        .site-header {
          background:var(--white); border-bottom:3px solid var(--navy);
          display:flex; flex-direction:row; justify-content:center; align-items:center;
          padding:12px 20px; position:relative; z-index:100;
          box-shadow:var(--shadow); gap:20px;
        }
        .site-logo  { max-height:70px; width:auto; display:block; flex-shrink:0; object-fit:contain; }

        /* ===== NAV ===== */
        .main-nav {
          background:var(--navy); border-bottom:3px solid var(--accent);
          position:sticky; top:0; z-index:99;
        }
        .nav-inner { display:flex; justify-content:center; }
        .nav-list  { display:flex; justify-content:center; list-style:none; flex-wrap:wrap; margin:0; padding:0; }
        .nav-list a {
          display:flex; align-items:center; gap:7px;
          padding:13px 18px; color:#fff; font-size:0.85rem; font-weight:600;
          border-bottom:3px solid transparent; transition:var(--transition); text-decoration:none;
        }
        .nav-list a:hover, .nav-list a.active {
          background:rgba(255,255,255,0.1); border-bottom-color:var(--accent); color: #fff;
        }
        .nav-toggle { display:none; background:none; border:none; color:#fff; font-size:1.4rem; cursor:pointer; padding:12px 18px; }

        /* ===== HERO ===== */
        .page-hero {
          background:linear-gradient(135deg, var(--navy-dk) 0%, var(--navy) 60%, var(--blue) 130%);
          padding:72px 24px 56px; text-align:center;
          position:relative; overflow:hidden;
        }
        .page-hero::before {
          content:''; position:absolute; inset:0;
          background:url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/svg%3E");
        }
        .page-hero h1 {
          font-size:clamp(1.9rem,4vw,3rem); font-weight:800; color:#fff;
          margin-bottom:12px; line-height:1.2; letter-spacing:0.01em;
        }
        .page-hero > p { color:rgba(255,255,255,0.8); max-width:560px; margin:0 auto; font-size:1rem; }

        /* Hero stats */
        .hero-stats {
          display:flex; justify-content:center; gap:32px; margin-top:28px;
          flex-wrap:wrap;
        }
        .hero-stat {
          display:flex; align-items:center; gap:8px;
          color:rgba(255,255,255,0.75); font-size:0.85rem;
        }
        .hero-stat i { color:var(--accent); }
        .hero-stat strong { color:#fff; }

        /* Search */
        .search-wrap { max-width:520px; margin:28px auto 0; position:relative; }
        .search-wrap input {
          width:100%; background:rgba(255,255,255,0.97); border:2px solid transparent;
          color:var(--text); border-radius:50px; padding:13px 48px 13px 50px;
          font-size:0.95rem; font-family:'Inter',sans-serif; outline:none;
          box-shadow:0 8px 30px rgba(0,0,0,0.2); transition:border-color 0.2s,box-shadow 0.2s;
        }
        .search-wrap input:focus { border-color:var(--accent); box-shadow:0 8px 30px rgba(255,106,0,0.3); }
        .search-icon { position:absolute; left:18px; top:50%; transform:translateY(-50%); color:var(--navy); font-size:1rem; pointer-events:none; }
        .clear-search {
          position:absolute; right:16px; top:50%; transform:translateY(-50%);
          background:none; border:none; color:var(--muted); cursor:pointer;
          font-size:0.9rem; display:none; padding:4px;
        }
        .clear-search:hover { color:var(--navy); }

        /* ===== TOOLBAR ===== */
        .toolbar-row {
          display:flex; align-items:center; justify-content:space-between;
          flex-wrap:wrap; gap:12px; margin-bottom:28px;
        }
        .toolbar-left { display:flex; align-items:center; gap:10px; }
        .section-title {
          font-size:1.3rem; font-weight:800; color:var(--navy);
          display:flex; align-items:center; gap:10px;
        }
        .section-title i { color:var(--accent); }
        .count-badge {
          background:var(--blue-light); color:var(--blue);
          border:1px solid rgba(20,97,209,0.2); border-radius:20px;
          padding:4px 14px; font-size:0.8rem; font-weight:700;
        }
        .sort-select {
          background:var(--white); border:1px solid var(--border);
          color:var(--text); border-radius:8px; padding:8px 14px;
          font-size:0.82rem; font-family:'Inter',sans-serif;
          outline:none; cursor:pointer; transition:var(--transition);
        }
        .sort-select:focus { border-color:var(--navy); }
        .view-btns { display:flex; gap:4px; }
        .view-btn {
          width:34px; height:34px; border:1px solid var(--border);
          background:var(--white); color:var(--muted); border-radius:8px;
          display:flex; align-items:center; justify-content:center;
          cursor:pointer; transition:var(--transition); font-size:0.85rem;
        }
        .view-btn.active, .view-btn:hover { background:var(--navy); color:#fff; border-color:var(--navy); }

        /* ===== CONTAINER ===== */
        .container-custom { max-width:1140px; margin:0 auto; padding:48px 24px 80px; }

        /* ===== GRILLE ===== */
        .cards-grid {
          display:grid;
          grid-template-columns:repeat(auto-fill, minmax(320px,1fr));
          gap:26px;
        }

        /* ===== MODE LISTE ===== */
        .cards-grid.list-view {
          grid-template-columns:1fr;
          gap:16px;
        }
        .cards-grid.list-view .card { flex-direction:row; }
        .cards-grid.list-view .cover-wrap { width:220px; flex-shrink:0; }
        .cards-grid.list-view .cover-wrap .cover,
        .cards-grid.list-view .cover-wrap .cover-placeholder { height:100%; min-height:160px; border-radius:0; }
        .cards-grid.list-view .card-body { padding:22px 24px; }

        /* ===== CARD ===== */
        .card {
          background:var(--white); border-radius:var(--radius);
          overflow:hidden; box-shadow:var(--shadow);
          display:flex; flex-direction:column;
          transition:transform var(--transition), box-shadow var(--transition);
          border:1px solid rgba(11,30,57,0.08); text-decoration:none;
        }
        .card:hover {
          transform:translateY(-6px);
          box-shadow:0 18px 44px rgba(11,30,57,0.18); color: inherit;
        }

        /* COVER */
        .cover-wrap {
          width:100%; position:relative; overflow:hidden;
          background:linear-gradient(135deg, var(--blue-light), #d6e6fb);
        }
        .cover-wrap::before { content:''; display:block; padding-top:56.25%; }
        .cover-wrap .cover {
          position:absolute; inset:0; width:100%; height:100%;
          object-fit:cover; object-position:center;
          transition:transform 0.5s ease;
        }
        .card:hover .cover-wrap .cover { transform:scale(1.04); }

        .cover-wrap .cover-placeholder {
          position:absolute; inset:0; display:flex; flex-direction:column;
          align-items:center; justify-content:center; gap:8px; font-size:3rem;
          background:linear-gradient(135deg, var(--blue-light) 0%, #c7dcf7 100%);
        }
        .cover-placeholder .placeholder-label {
          font-size:0.72rem; font-weight:700; color:var(--navy);
          text-transform:uppercase; letter-spacing:0.06em; opacity:0.7;
        }

        .cover-overlay {
          position:absolute; inset:0; background:rgba(7,21,39,0);
          display:flex; align-items:center; justify-content:center;
          transition:background 0.3s;
        }
        .cover-overlay .overlay-icon {
          opacity:0; transform:scale(0.7); transition:opacity 0.3s, transform 0.3s;
          background:rgba(255,255,255,0.9); color:var(--navy); width:44px; height:44px; border-radius:50%;
          display:flex; align-items:center; justify-content:center; font-size:1rem; font-weight:700;
        }
        .card:hover .cover-overlay              { background:rgba(7,21,39,0.28); }
        .card:hover .cover-overlay .overlay-icon { opacity:1; transform:scale(1); }

        /* BODY */
        .card-body { padding:20px 22px; flex:1; display:flex; flex-direction:column; }
        .card-meta-top { display:flex; align-items:center; justify-content:space-between; margin-bottom:10px; }
        .badge-article {
          display:inline-flex; align-items:center; gap:5px;
          background:var(--blue-light); color:var(--blue);
          border-radius:6px; padding:3px 10px; font-size:0.7rem; font-weight:700;
          text-transform:uppercase; letter-spacing:0.05em;
        }
        .read-time-badge { font-size:0.72rem; color:var(--muted); display:flex; align-items:center; gap:4px; }
        .card h3 {
          font-size:1.02rem; font-weight:700; margin-bottom:8px; line-height:1.4; color:var(--text);
          display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;
        }
        .card .excerpt {
          color:var(--muted); font-size:0.86rem; line-height:1.65; flex:1; margin-bottom:16px;
          display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden;
        }
        .card-footer { display:flex; align-items:center; justify-content:space-between; padding-top:12px; border-top:1px solid var(--blue-light); }
        .card .date { color:#999; font-size:0.76rem; display:flex; align-items:center; gap:6px; }
        .read-more {
          display:inline-flex; align-items:center; gap:6px; background:var(--navy); color:#fff;
          padding:6px 14px; border-radius:8px; font-size:0.78rem; font-weight:700; transition:var(--transition);
        }
        .card:hover .read-more { background:var(--blue); gap:10px; color:#fff;}

        /* ===== EMPTY / NO RESULTS ===== */
        .empty-state { text-align:center; padding:80px 20px; color:#888; }
        .empty-state .empty-icon { font-size:4rem; margin-bottom:16px; display:block; opacity:0.5; }
        .empty-state p  { font-size:1rem; }
        #noResults { display:none; }

        /* ===== PAGINATION ===== */
        .pagination { display:flex; justify-content:center; gap:8px; margin-top:48px; flex-wrap:wrap; }
        .page-btn {
          width:38px; height:38px; border-radius:9px; display:flex; align-items:center; justify-content:center;
          background:var(--white); border:1px solid var(--border); color:var(--text); font-size:0.88rem; font-weight:600;
          cursor:pointer; transition:var(--transition);
        }
        .page-btn:hover, .page-btn.active { background:var(--navy); color:#fff; border-color:var(--navy); }
        .page-btn.disabled { opacity:0.4; pointer-events:none; }

        /* ===== STATS ===== */
        .stats-section { background:var(--navy); padding:50px 20px; display:flex; justify-content:center; gap:40px; flex-wrap:wrap; }
        .stat-card         { text-align:center; color:#fff; }
        .stat-card .number { font-size:2.4rem; font-weight:800; color:var(--accent); }
        .stat-card .label  { font-size:0.85rem; opacity:0.9; margin-top:4px; }

        /* ===== CONTACT ===== */
        .contact-section { background:var(--navy-dk); color:#fff; padding:60px 20px; text-align:center; }
        .contact-section h2 { font-size:1.6rem; font-weight:800; margin-bottom:28px; color:var(--accent); }
        .contact-grid { display:flex; justify-content:center; gap:30px; flex-wrap:wrap; }
        .contact-item {
          display:flex; align-items:center; gap:12px; background:rgba(255,255,255,0.07); padding:16px 24px;
          border-radius:var(--radius); transition:var(--transition); text-align:left;
        }
        .contact-item:hover { background:rgba(255,255,255,0.14); transform:translateY(-3px); }
        .contact-item i   { color:var(--accent); font-size:1.2rem; width:24px; flex-shrink:0; }
        .contact-item span{ font-size:0.9rem; }

        /* ===== FOOTER ===== */
        footer { background:#050d18; color:#94a3b8; text-align:center; padding:22px 20px; font-size:0.78rem; }
        footer span { color:var(--accent); }

        /* ===== SCROLL TOP ===== */
        .scroll-top {
          position:fixed; bottom:28px; right:28px; background:var(--navy); color:#fff; border:none;
          width:44px; height:44px; border-radius:50%; font-size:1rem; cursor:pointer;
          box-shadow:0 4px 14px rgba(0,0,0,0.25); opacity:0; pointer-events:none; transition:var(--transition); z-index:200;
        }
        .scroll-top.visible { opacity:1; pointer-events:auto; }
        .scroll-top:hover   { background:var(--blue); transform:translateY(-3px); }

        /* ===== BOUTON ACCÈS ADMIN ===== */
        .admin-btn {
          position: fixed; bottom: 28px; left: 28px; display: flex; align-items: center; gap: 8px;
          background: rgba(5, 13, 24, 0.75); color: rgba(255,255,255,0.55);
          border: 1px solid rgba(255,255,255,0.12); border-radius: 50px; padding: 9px 16px;
          font-size: 0.75rem; font-weight: 600; font-family: 'Inter', sans-serif;
          cursor: pointer; text-decoration: none; backdrop-filter: blur(8px);
          transition: var(--transition); z-index: 200; opacity: 0.35;
        }
        .admin-btn:hover {
          background: var(--navy-dk); color: #fff; border-color: var(--accent);
          opacity: 1; transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }
        .admin-btn i { font-size: 0.8rem; color: var(--accent); }

        /* ===== RESPONSIVE ===== */
        @media(max-width:900px){
          .cards-grid  { grid-template-columns:repeat(auto-fill,minmax(270px,1fr)); }
          .cards-grid.list-view .cover-wrap { width:180px; }
        }
        @media(max-width:600px){
          .site-header { padding:10px 14px; justify-content:center; gap:24px; }
          .site-logo   { max-height:52px; }
          .nav-toggle  { display:block; width:100%; text-align:left; }
          .nav-inner   { display:none; flex-direction:column; width:100%; }
          .nav-inner.open { display:flex; }
          .nav-list    { flex-direction:column; width:100%; }
          .nav-list li { width:100%; }
          .nav-list a  { padding:14px 22px; border-bottom:1px solid rgba(255,255,255,0.08); font-size:0.95rem; }
          .page-hero   { padding:44px 16px 36px; }
          .hero-stats  { gap:16px; }
          .container-custom { padding:28px 14px 60px; }
          .cards-grid  { grid-template-columns:1fr; gap:16px; }
          .cards-grid.list-view .card { flex-direction:column; }
          .cards-grid.list-view .cover-wrap { width:100%; }
          .toolbar-row { flex-direction:column; align-items:stretch; }
          .toolbar-left, .toolbar-right { justify-content:space-between; }
          .stats-section { display:grid; grid-template-columns:1fr 1fr; gap:20px; padding:36px 16px; }
          .contact-grid  { flex-direction:column; align-items:stretch; gap:14px; }
          .contact-item  { padding:14px 16px; word-break:break-word; }
          footer { font-size:0.72rem; }
          .scroll-top { bottom:16px; right:16px; width:38px; height:38px; }
          .admin-btn { bottom: 16px; left: 16px; padding: 8px 12px; font-size:0.7rem; }
        }
    </style>
</head>

<body>

    <!-- Bouton accès admin (discret, coin bas gauche) -->
    <a href="admin/login.php" class="admin-btn" aria-label="Accès administration">
      <i class="fas fa-lock"></i> Accès Admin
    </a>

    <!-- ===== HEADER ===== -->
    <header class="site-header">
      <img src="../photos/logo d'equipe/logo_equipe.jpeg" alt="Logo de l'équipe Matrix #11098" class="site-logo"/>
    </header>

    <!-- ===== NAV PROPRE ET RECONSTRUITE ===== -->
    <nav class="main-nav" aria-label="Navigation principale">
      <button class="nav-toggle" aria-expanded="false" aria-controls="nav-inner" aria-label="Menu">
        <i class="fas fa-bars"></i>
      </button>
      <div class="nav-inner" id="nav-inner">
        <ul class="nav-list">
          <li><a href="index.html"><i class="fas fa-home"></i> Accueil</a></li>
          <li><a href="about.html"><i class="fas fa-users"></i> À propos</a></li>
          <li><a href="team.html"><i class="fas fa-user-friends"></i> Équipe</a></li>
          <li><a href="sponsors.html"><i class="fas fa-handshake"></i> Sponsors</a></li>
          <li><a href="index.php" class="active"><i class="fas fa-newspaper"></i> Blog</a></li>
          <li><a href="contact.html"><i class="fas fa-envelope"></i> Contact</a></li>
        </ul>
      </div>
    </nav>

    <!-- ===== HERO ===== -->
    <section class="page-hero">
      <h1>Actualités &amp; Coulisses</h1>
      <p>Suivez la progression de Matrix #11098 : conception, fabrication, compétitions et vie d'équipe.</p>
      <div class="hero-stats">
        <div class="hero-stat"><i class="fas fa-file-lines"></i> <strong><?= $total ?></strong> article<?= $total > 1 ? 's' : '' ?> publié<?= $total > 1 ? 's' : '' ?></div>
        <div class="hero-stat"><i class="fas fa-robot"></i> <strong>#11098</strong> Team Matrix</div>
        <div class="hero-stat"><i class="fas fa-trophy"></i> Saison FRC en cours</div>
      </div>
      <div class="search-wrap">
        <i class="fas fa-search search-icon"></i>
        <input type="text" id="searchInput" placeholder="Titre, mot-clé, sujet..."
               oninput="handleSearch(this.value)" autocomplete="off" aria-label="Rechercher un article">
        <button class="clear-search" id="clearBtn" onclick="clearSearch()" aria-label="Effacer">
          <i class="fas fa-xmark"></i>
        </button>
      </div>
    </section>

    <!-- ===== ARTICLES ===== -->
    <main class="container-custom">
      <div class="toolbar-row">
        <div class="toolbar-left">
          <div class="section-title"><i class="fas fa-book-open"></i> Tous les articles</div>
          <span class="count-badge" id="countBadge"><?= $total ?> article<?= $total > 1 ? 's' : '' ?></span>
        </div>
        <div class="toolbar-right" style="display:flex;gap:10px;align-items:center">
          <select class="sort-select" id="sortSelect" onchange="sortCards(this.value)" aria-label="Trier">
            <option value="newest">Plus récents</option>
            <option value="oldest">Plus anciens</option>
            <option value="alpha">A → Z</option>
          </select>
          <div class="view-btns" role="group" aria-label="Mode d'affichage">
            <button class="view-btn active" id="btnGrid" onclick="setView('grid')" title="Grille" aria-pressed="true">
              <i class="fas fa-grip"></i>
            </button>
            <button class="view-btn" id="btnList" onclick="setView('list')" title="Liste" aria-pressed="false">
              <i class="fas fa-list"></i>
            </button>
          </div>
        </div>
      </div>

      <?php if(empty($posts)): ?>
      <div class="empty-state">
        <span class="empty-icon"><i class="fas fa-folder-open"></i></span>
        <p>Aucun article publié pour le moment.<br>Revenez bientôt pour suivre nos avancées !</p>
      </div>
      <?php else: ?>

      <div class="cards-grid" id="grid">
        <?php foreach($posts as $p): ?>
        <a class="card"
           href="post.php?slug=<?= htmlspecialchars($p['slug']) ?>"
           data-title="<?= strtolower(htmlspecialchars($p['title'], ENT_QUOTES)) ?>"
           data-excerpt="<?= strtolower(htmlspecialchars($p['excerpt'] ?? '', ENT_QUOTES)) ?>"
           data-date="<?= $p['created_at'] ?>">

          <div class="cover-wrap">
            <?php if(!empty($p['cover_image'])): ?>
              <img class="cover" src="uploads/<?= htmlspecialchars($p['cover_image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy" decoding="async">
            <?php else: ?>
              <div class="cover-placeholder">
                <span>🤖</span>
                <span class="placeholder-label">Matrix</span>
              </div>
            <?php endif; ?>
            <div class="cover-overlay">
              <div class="overlay-icon"><i class="fas fa-arrow-right"></i></div>
            </div>
          </div>

          <div class="card-body">
            <div class="card-meta-top">
              <span class="badge-article"><i class="fas fa-robot"></i> Article</span>
              <span class="read-time-badge">
                <i class="fas fa-clock"></i> <?= $p['read_time'] ?> min
              </span>
            </div>
            <h3><?= htmlspecialchars($p['title']) ?></h3>
            <?php if(!empty($p['excerpt'])): ?>
              <p class="excerpt"><?= htmlspecialchars($p['excerpt']) ?></p>
            <?php endif; ?>
            <div class="card-footer">
              <span class="date">
                <i class="fas fa-calendar-days"></i>
                <?= date("d M Y", strtotime($p['created_at'])) ?>
              </span>
              <span class="read-more">Lire <i class="fas fa-arrow-right"></i></span>
            </div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>

      <div id="noResults" class="empty-state">
        <span class="empty-icon"><i class="fas fa-magnifying-glass"></i></span>
        <p id="noResultsMsg">Aucun résultat pour cette recherche.</p>
      </div>

      <!-- Pagination JS -->
      <div class="pagination" id="pagination"></div>

      <?php endif; ?>
    </main>

    <!-- ===== STATS ===== -->
    <section class="stats-section" aria-label="Chiffres clés">
      <div class="stat-card">
        <div class="number"><?= $total ?>+</div>
        <div class="label"><i class="fas fa-newspaper"></i> Articles publiés</div>
      </div>
      <div class="stat-card">
        <div class="number">11098</div>
        <div class="label"><i class="fas fa-robot"></i> Numéro d'équipe</div>
      </div>
      <div class="stat-card">
        <div class="number">100%</div>
        <div class="label"><i class="fas fa-users-gear"></i> Esprit d'équipe</div>
      </div>
      <div class="stat-card">
        <div class="number">24/7</div>
        <div class="label"><i class="fas fa-clock"></i> Atelier disponible</div>
      </div>
    </section>

    <!-- ===== CONTACT ===== -->
    <section class="contact-section" aria-labelledby="contact-title">
      <h2 id="contact-title">Contactez l'équipe Matrix</h2>
      <div class="contact-grid">
        <div class="contact-item"><i class="fas fa-envelope"></i><span>contact@matrix11098.ma</span></div>
        <div class="contact-item"><i class="fas fa-phone"></i><span>+212 6 00 00 00 00</span></div>
        <div class="contact-item">
          <i class="fas fa-location-dot"></i>
          <span>Atelier de Robotique — Équipe Matrix #11098, Casablanca-Settat, Maroc</span>
        </div>
      </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer>
      © 2026 — <span>Matrix #11098</span> — First Robotics Competition
      &nbsp;·&nbsp;
      <a href="admin/login.php" style="color:rgba(255,255,255,0.25); font-size:0.72rem; transition:color 0.2s" onmouseover="this.style.color='#ff6a00'" onmouseout="this.style.color='rgba(255,255,255,0.25)'">
        <i class="fas fa-lock" style="font-size:0.65rem"></i> Admin
      </a>
    </footer>

    <button class="scroll-top" id="scrollTop" aria-label="Retour en haut">
      <i class="fas fa-arrow-up"></i>
    </button>

    <!-- ===== SCRIPTS ===== -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      const CARDS_PER_PAGE = 9;
      let currentPage  = 1;
      let currentQuery = '';
      let currentSort  = 'newest';
      let currentView  = localStorage.getItem('blogView') || 'grid';

      // ── Init ──
      window.addEventListener('DOMContentLoaded', () => {
        setView(currentView, false);
        renderPage();
      });

      // ── Recherche ──
      function handleSearch(val){
        currentQuery = val.toLowerCase().trim();
        currentPage  = 1;
        document.getElementById('clearBtn').style.display = currentQuery ? 'block' : 'none';
        renderPage();
      }
      function clearSearch(){
        document.getElementById('searchInput').value = '';
        handleSearch('');
      }

      // ── Tri ──
      function sortCards(val){
        currentSort = val; currentPage = 1; renderPage();
      }

      // ── Vue grille / liste ──
      function setView(v, save = true){
        currentView = v;
        if(save) localStorage.setItem('blogView', v);
        const grid = document.getElementById('grid');
        if(grid) {
            grid.classList.toggle('list-view', v === 'list');
        }
        const btnGrid = document.getElementById('btnGrid');
        const btnList = document.getElementById('btnList');
        if(btnGrid && btnList) {
            btnGrid.classList.toggle('active', v === 'grid');
            btnList.classList.toggle('active', v === 'list');
            btnGrid.setAttribute('aria-pressed', v === 'grid');
            btnList.setAttribute('aria-pressed', v === 'list');
        }
      }

      // ── Render principal ──
      function renderPage(){
        const allCards = Array.from(document.querySelectorAll('#grid .card'));
        if(allCards.length === 0) return;

        // 1. Filtrer
        let filtered = allCards.filter(c => {
          if(!currentQuery) return true;
          return c.dataset.title.includes(currentQuery) || c.dataset.excerpt.includes(currentQuery);
        });

        // 2. Trier
        filtered.sort((a, b) => {
          if(currentSort === 'newest') return new Date(b.dataset.date) - new Date(a.dataset.date);
          if(currentSort === 'oldest') return new Date(a.dataset.date) - new Date(b.dataset.date);
          if(currentSort === 'alpha')  return a.dataset.title.localeCompare(b.dataset.title);
        });

        // 3. Pagination
        const total   = filtered.length;
        const pages   = Math.ceil(total / CARDS_PER_PAGE);
        if(currentPage > pages) currentPage = 1;
        const start   = (currentPage - 1) * CARDS_PER_PAGE;
        const visible = filtered.slice(start, start + CARDS_PER_PAGE);

        // 4. Afficher / masquer
        allCards.forEach(c => {
          c.style.display = 'none';
          c.style.order   = '';
        });
        filtered.forEach((c, i) => c.style.order = i);
        visible.forEach(c => c.style.display = '');

        // 5. Badge compteur
        const countBadge = document.getElementById('countBadge');
        if(countBadge) countBadge.textContent = total + ' article' + (total > 1 ? 's' : '');

        // 6. No results
        const noResults = document.getElementById('noResults');
        if(noResults) {
            noResults.style.display = total === 0 ? 'block' : 'none';
            if(total === 0 && currentQuery) {
              document.getElementById('noResultsMsg').textContent = `Aucun résultat pour « ${currentQuery} ».`;
            }
        }

        // 7. Pagination
        renderPagination(pages);
      }

      // ── Pagination ──
      function renderPagination(pages){
        const wrap = document.getElementById('pagination');
        if(!wrap) return;
        wrap.innerHTML = '';
        if(pages <= 1) return;

        const prev = btn('<i class="fas fa-chevron-left"></i>', currentPage === 1);
        prev.addEventListener('click', () => { if(currentPage > 1){ currentPage--; renderPage(); scrollToGrid(); }});
        wrap.appendChild(prev);

        for(let i = 1; i <= pages; i++){
          const b = btn(i, false, i === currentPage);
          b.addEventListener('click', () => { currentPage = i; renderPage(); scrollToGrid(); });
          wrap.appendChild(b);
        }

        const next = btn('<i class="fas fa-chevron-right"></i>', currentPage === pages);
        next.addEventListener('click', () => { if(currentPage < pages){ currentPage++; renderPage(); scrollToGrid(); }});
        wrap.appendChild(next);
      }

      function btn(label, disabled = false, active = false){
        const b = document.createElement('button');
        b.className = 'page-btn' + (disabled?' disabled':'') + (active?' active':'');
        b.innerHTML = label;
        return b;
      }

      function scrollToGrid(){
        const grid = document.getElementById('grid');
        if(grid) grid.scrollIntoView({ behavior:'smooth', block:'start' });
      }

      // ── Menu hamburger ──
      const toggle   = document.querySelector('.nav-toggle');
      const navInner = document.getElementById('nav-inner');
      if(toggle && navInner){
          toggle.addEventListener('click', () => {
            const open = navInner.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open);
            toggle.querySelector('i').className = open ? 'fas fa-xmark' : 'fas fa-bars';
          });
      }

      // ── Scroll to top ──
      const scrollBtn = document.getElementById('scrollTop');
      if(scrollBtn){
          window.addEventListener('scroll', () =>
            scrollBtn.classList.toggle('visible', window.scrollY > 300)
          );
          scrollBtn.addEventListener('click', () =>
            window.scrollTo({ top:0, behavior:'smooth' })
          );
      }
    </script>
</body>
</html>