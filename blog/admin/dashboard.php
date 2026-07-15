<?php
session_start();
if(empty($_SESSION['is_admin'])){ header("Location: login.php"); exit; }
require __DIR__ . "/../db.php";

// ── Notification post-action ──
$toast = '';
if(isset($_GET['created']))  $toast = 'success|Article publié avec succès !';
if(isset($_GET['updated']))  $toast = 'success|Article mis à jour !';
if(isset($_GET['deleted']))  $toast = 'danger|Article supprimé.';

// ── Stats globales ──
$posts = $pdo->query("
  SELECT id, title, slug, is_published, created_at,
         CHAR_LENGTH(content) as content_len
  FROM posts
  ORDER BY created_at DESC
")->fetchAll();

$total     = count($posts);
$published = count(array_filter($posts, fn($p) => $p['is_published']));
$drafts    = $total - $published;

// Dernier article
$latest = $posts[0] ?? null;

// Mois courant
$thisMonth = $pdo->query("
  SELECT COUNT(*) FROM posts
  WHERE MONTH(created_at) = MONTH(NOW()) AND YEAR(created_at) = YEAR(NOW())
")->fetchColumn();
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --green:        #006633;
      --green-dk:     #004d26;
      --green-md:     #00803f;
      --green-light:  #e8f5ee;
      --green-glow:   rgba(0,102,51,0.15);
      --gold:         #c8a84b;
      --gold-light:   rgba(200,168,75,0.15);
      --bg:           #f0f4f1;
      --surface:      #ffffff;
      --surface2:     #f5faf7;
      --border:       #d0e4d8;
      --text:         #1a1a2e;
      --muted:        #6b7c72;
      --danger:       #d63163;
      --danger-bg:    rgba(214,49,99,0.08);
      --danger-light: rgba(214,49,99,0.12);
      --warning:      #d97706;
      --warning-bg:   rgba(217,119,6,0.1);
      --success:      #16a34a;
      --success-bg:   rgba(22,163,74,0.1);
      --radius:       14px;
      --shadow:       0 4px 20px rgba(0,0,0,0.08);
      --shadow-md:    0 8px 32px rgba(0,0,0,0.12);
      --transition:   0.25s ease;
    }
    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
    html { scroll-behavior:smooth; }
    body { font-family:'Inter',sans-serif; background:var(--bg); color:var(--text); min-height:100vh; }
    a    { text-decoration:none; color:inherit; }

    /* ══ SIDEBAR ══ */
    .sidebar {
      position:fixed; top:0; left:0; height:100vh; width:240px;
      background:var(--green-dk); display:flex; flex-direction:column;
      z-index:100; box-shadow:4px 0 20px rgba(0,0,0,0.15);
      transition:transform var(--transition);
      overflow-y:auto;
    }
    .sidebar-logo {
      display:flex; align-items:center; gap:12px;
      padding:24px 20px 20px; border-bottom:1px solid rgba(255,255,255,0.1);
      margin-bottom:12px;
    }
    .logo-icon  { width:40px; height:40px; border-radius:10px; background:var(--gold); display:flex; align-items:center; justify-content:center; font-size:1.2rem; flex-shrink:0; }
    .logo-text  { color:#fff; font-weight:800; font-size:1.1rem; line-height:1.1; }
    .logo-sub   { color:rgba(255,255,255,0.5); font-size:0.72rem; }

    .nav-section {
      padding:16px 20px 6px;
      font-size:0.68rem; font-weight:700;
      text-transform:uppercase; letter-spacing:0.1em;
      color:rgba(255,255,255,0.35);
    }

    .nav-item {
      display:flex; align-items:center; gap:12px; padding:10px 20px;
      color:rgba(255,255,255,0.7); font-size:0.88rem; font-weight:600;
      transition:var(--transition); margin:2px 10px; border-radius:10px;
    }
    .nav-item i { width:18px; text-align:center; font-size:0.85rem; flex-shrink:0; }
    .nav-item:hover        { background:rgba(255,255,255,0.1); color:#fff; }
    .nav-item.active       { background:var(--gold); color:var(--green-dk); }
    .nav-item.active i     { color:var(--green-dk); }

    .sidebar-footer        { margin-top:auto; padding:12px 10px; border-top:1px solid rgba(255,255,255,0.1); }
    .nav-item.logout       { color:rgba(255,120,120,0.85); }
    .nav-item.logout:hover { background:rgba(214,49,99,0.15); color:#ff9090; }

    /* ══ MAIN ══ */
    .main  { margin-left:240px; min-height:100vh; display:flex; flex-direction:column; }

    /* Topbar */
    .topbar {
      background:var(--surface); border-bottom:3px solid var(--green);
      padding:16px 32px; display:flex; align-items:center; justify-content:space-between;
      position:sticky; top:0; z-index:50; box-shadow:0 2px 12px rgba(0,0,0,0.06);
    }
    .topbar-title  { font-size:1.3rem; font-weight:800; color:var(--green); display:flex; align-items:center; gap:10px; }
    .topbar-title i{ color:var(--gold); }
    .topbar-sub    { font-size:0.82rem; color:var(--muted); margin-top:2px; }
    .topbar-right  { display:flex; align-items:center; gap:12px; }
    .btn-new {
      display:inline-flex; align-items:center; gap:8px;
      background:var(--green); color:#fff;
      padding:10px 20px; border-radius:10px; font-size:0.88rem; font-weight:700;
      transition:var(--transition);
    }
    .btn-new:hover { background:var(--green-dk); transform:translateY(-2px); box-shadow:0 6px 20px rgba(0,102,51,0.3); }
    .btn-view-blog {
      display:inline-flex; align-items:center; gap:7px;
      background:var(--green-light); color:var(--green);
      border:1px solid rgba(0,102,51,0.2);
      padding:9px 16px; border-radius:10px; font-size:0.85rem; font-weight:600;
      transition:var(--transition);
    }
    .btn-view-blog:hover { background:var(--green); color:#fff; }

    /* Hamburger (mobile) */
    .hamburger {
      display:none; background:var(--green); border:none; color:#fff;
      width:38px; height:38px; border-radius:9px; font-size:1rem;
      cursor:pointer; align-items:center; justify-content:center;
    }

    /* ══ CONTENT ══ */
    .content { padding:28px 32px; flex:1; }

    /* ══ TOAST ══ */
    .toast {
      display:flex; align-items:center; gap:12px;
      padding:14px 18px; border-radius:10px; margin-bottom:24px;
      font-size:0.9rem; font-weight:600; animation:slideIn 0.3s ease;
    }
    @keyframes slideIn { from{opacity:0;transform:translateY(-8px)} to{opacity:1;transform:translateY(0)} }
    .toast.success { background:var(--success-bg); border:1px solid rgba(22,163,74,0.25); color:var(--success); }
    .toast.danger  { background:var(--danger-bg);  border:1px solid rgba(214,49,99,0.25);  color:var(--danger); }

    /* ══ STATS GRID ══ */
    .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:18px; margin-bottom:28px; }
    .stat-card  {
      background:var(--surface); border:1px solid var(--border);
      border-radius:var(--radius); padding:20px 22px;
      display:flex; align-items:center; gap:16px;
      box-shadow:var(--shadow); transition:var(--transition);
      position:relative; overflow:hidden;
    }
    .stat-card::after {
      content:''; position:absolute; top:0; left:0; width:4px; height:100%;
      border-radius:4px 0 0 4px;
    }
    .stat-card.green::after  { background:var(--green); }
    .stat-card.gold::after   { background:var(--gold); }
    .stat-card.warning::after{ background:var(--warning); }
    .stat-card.blue::after   { background:#3b82f6; }
    .stat-card:hover { transform:translateY(-3px); box-shadow:var(--shadow-md); }
    .stat-icon {
      width:48px; height:48px; border-radius:12px; flex-shrink:0;
      display:flex; align-items:center; justify-content:center; font-size:1.2rem;
    }
    .stat-icon.green   { background:var(--green-light);  color:var(--green); }
    .stat-icon.gold    { background:var(--gold-light);    color:var(--gold); }
    .stat-icon.warning { background:var(--warning-bg);    color:var(--warning); }
    .stat-icon.blue    { background:rgba(59,130,246,0.12);color:#3b82f6; }
    .stat-num   { font-size:2rem; font-weight:800; line-height:1; color:var(--text); }
    .stat-label { font-size:0.78rem; color:var(--muted); margin-top:3px; font-weight:600; text-transform:uppercase; letter-spacing:0.04em; }
    .stat-trend { font-size:0.72rem; margin-top:4px; font-weight:600; }
    .stat-trend.up   { color:var(--success); }
    .stat-trend.muted{ color:var(--muted); }

    /* ══ TABLE CARD ══ */
    .table-card {
      background:var(--surface); border:1px solid var(--border);
      border-radius:var(--radius); overflow:hidden; box-shadow:var(--shadow);
    }
    .table-topbar {
      padding:16px 22px; border-bottom:1px solid var(--border);
      display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px;
      background:var(--surface2);
    }
    .table-topbar-left { display:flex; align-items:center; gap:12px; }
    .table-title { font-size:0.95rem; font-weight:800; color:var(--text); display:flex; align-items:center; gap:8px; }
    .table-title i { color:var(--gold); }
    .count-pill { background:var(--green-light); color:var(--green); border:1px solid rgba(0,102,51,0.2); border-radius:20px; padding:3px 12px; font-size:0.75rem; font-weight:700; }
    .table-topbar-right { display:flex; align-items:center; gap:10px; }

    .search-box {
      background:#fff; border:1.5px solid var(--border); color:var(--text);
      border-radius:9px; padding:8px 14px 8px 36px;
      font-size:0.85rem; font-family:'Inter',sans-serif; outline:none; width:220px;
      transition:border-color var(--transition), box-shadow var(--transition);
    }
    .search-box:focus { border-color:var(--green); box-shadow:0 0 0 3px var(--green-glow); }
    .search-wrap { position:relative; }
    .search-wrap i { position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:0.8rem; pointer-events:none; }

    .filter-select {
      background:#fff; border:1.5px solid var(--border); color:var(--text);
      border-radius:9px; padding:8px 12px; font-size:0.82rem; font-family:'Inter',sans-serif;
      outline:none; cursor:pointer; transition:border-color var(--transition);
    }
    .filter-select:focus { border-color:var(--green); }

    table { width:100%; border-collapse:collapse; }
    thead tr { background:var(--surface2); }
    th {
      text-align:left; padding:11px 20px; font-size:0.73rem;
      text-transform:uppercase; letter-spacing:0.07em; color:var(--muted);
      border-bottom:1px solid var(--border); font-weight:700; white-space:nowrap;
      cursor:pointer; user-select:none;
    }
    th:hover { color:var(--green); }
    th .sort-icon { margin-left:4px; opacity:0.4; }
    th.sorted .sort-icon { opacity:1; color:var(--green); }
    td { padding:13px 20px; border-bottom:1px solid var(--border); font-size:0.88rem; vertical-align:middle; }
    tbody tr:last-child td { border-bottom:none; }
    tbody tr:hover td { background:var(--green-light); }
    tbody tr { transition:background var(--transition); }

    .post-title-cell { display:flex; flex-direction:column; gap:3px; }
    .post-title-cell strong { font-weight:700; color:var(--text); }
    .post-title-cell span   { font-size:0.74rem; color:var(--muted); }

    .slug-badge {
      display:inline-block; background:var(--surface2); border:1px solid var(--border);
      color:var(--muted); border-radius:6px; padding:3px 8px;
      font-size:0.74rem; font-family:'Consolas',monospace; max-width:160px;
      overflow:hidden; text-overflow:ellipsis; white-space:nowrap;
    }

    .status-badge {
      display:inline-flex; align-items:center; gap:5px;
      border-radius:20px; padding:4px 10px; font-size:0.75rem; font-weight:700;
      white-space:nowrap;
    }
    .status-badge.pub   { background:var(--success-bg); color:var(--success); }
    .status-badge.draft { background:var(--warning-bg); color:var(--warning); }
    .status-dot { width:6px; height:6px; border-radius:50%; background:currentColor; }

    .actions-cell { display:flex; gap:6px; flex-wrap:wrap; }
    .btn-action {
      display:inline-flex; align-items:center; gap:5px;
      padding:5px 11px; border-radius:7px; font-size:0.76rem; font-weight:700;
      cursor:pointer; border:none; transition:var(--transition); white-space:nowrap;
    }
    .btn-action.view    { background:var(--green-light);  color:var(--green); border:1px solid rgba(0,102,51,0.15); }
    .btn-action.edit    { background:rgba(59,130,246,0.1); color:#2563eb; border:1px solid rgba(59,130,246,0.2); }
    .btn-action.toggle  { background:var(--warning-bg);   color:var(--warning); border:1px solid rgba(217,119,6,0.2); }
    .btn-action.delete  { background:var(--danger-bg);    color:var(--danger); border:1px solid rgba(214,49,99,0.2); }
    .btn-action:hover   { filter:brightness(0.92); transform:translateY(-1px); }

    /* ══ EMPTY STATE ══ */
    .empty-state { text-align:center; padding:72px 20px; }
    .empty-icon  { width:80px; height:80px; border-radius:50%; background:var(--green-light); display:flex; align-items:center; justify-content:center; font-size:2rem; margin:0 auto 20px; }
    .empty-state h3 { font-size:1.1rem; font-weight:700; margin-bottom:8px; }
    .empty-state p  { color:var(--muted); font-size:0.9rem; margin-bottom:22px; }

    /* Pagination */
    .table-footer {
      padding:14px 20px; border-top:1px solid var(--border);
      display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;
      background:var(--surface2);
    }
    .page-info { font-size:0.8rem; color:var(--muted); }
    .pagination { display:flex; gap:4px; }
    .page-btn {
      width:32px; height:32px; border-radius:7px; border:1px solid var(--border);
      background:var(--surface); color:var(--text); font-size:0.82rem; font-weight:600;
      cursor:pointer; display:flex; align-items:center; justify-content:center;
      transition:var(--transition);
    }
    .page-btn:hover, .page-btn.active { background:var(--green); color:#fff; border-color:var(--green); }
    .page-btn.disabled { opacity:0.4; pointer-events:none; }

    /* ══ MODAL ══ */
    .modal-overlay {
      display:none; position:fixed; inset:0;
      background:rgba(0,0,0,0.5); z-index:999;
      align-items:center; justify-content:center;
      backdrop-filter:blur(4px);
    }
    .modal-overlay.open { display:flex; }
    .modal-box {
      background:var(--surface); border:1px solid var(--border);
      border-radius:18px; padding:36px 32px; max-width:420px; width:90%;
      text-align:center; box-shadow:var(--shadow-md);
      animation:popIn 0.2s ease;
    }
    @keyframes popIn { from{opacity:0;transform:scale(0.95)} to{opacity:1;transform:scale(1)} }
    .modal-icon {
      width:64px; height:64px; border-radius:50%; background:var(--danger-bg);
      display:flex; align-items:center; justify-content:center;
      font-size:1.6rem; margin:0 auto 16px; color:var(--danger);
    }
    .modal-box h2 { font-size:1.2rem; font-weight:800; margin-bottom:8px; }
    .modal-box p  { color:var(--muted); font-size:0.88rem; margin-bottom:28px; line-height:1.6; }
    .modal-actions { display:flex; gap:12px; justify-content:center; }
    .btn-cancel {
      padding:10px 24px; border-radius:9px; background:var(--surface2);
      border:1px solid var(--border); color:var(--text); cursor:pointer;
      font-size:0.88rem; font-weight:600; font-family:'Inter',sans-serif;
      transition:var(--transition);
    }
    .btn-cancel:hover { border-color:var(--green); color:var(--green); }
    .btn-confirm-del {
      padding:10px 24px; border-radius:9px; background:var(--danger);
      color:#fff; font-weight:700; font-size:0.88rem;
      text-decoration:none; display:inline-flex; align-items:center; gap:7px;
      transition:var(--transition);
    }
    .btn-confirm-del:hover { background:#b91c4b; transform:translateY(-1px); }

    /* ══ RESPONSIVE ══ */
    @media(max-width:1200px){ .stats-grid { grid-template-columns:repeat(2,1fr); } }
    @media(max-width:900px) {
      .sidebar { transform:translateX(-100%); }
      .sidebar.open { transform:translateX(0); }
      .main { margin-left:0; }
      .topbar { padding:12px 16px; }
      .hamburger { display:flex; }
      .content { padding:20px 16px; }
      .stats-grid { grid-template-columns:repeat(2,1fr); gap:14px; }
    }
    @media(max-width:600px){
      .stats-grid { grid-template-columns:1fr 1fr; gap:12px; }
      .stat-num   { font-size:1.6rem; }
      .search-box { width:160px; }
      .table-topbar { flex-direction:column; align-items:stretch; }
      .table-topbar-right { flex-wrap:wrap; }
    }
  </style>
</head>
<body>

<!-- ══ SIDEBAR ══ -->
<div class="sidebar" id="sidebar">

  <div class="sidebar-logo">
    <div class="logo-icon"><i class="fas fa-flask" style="color:var(--green-dk)"></i></div>
    <div>
      <div class="logo-text">Admin Panel</div>
      <div class="logo-sub">Gestion du site</div>
    </div>
  </div>

  <!-- Blog -->
  <div class="nav-section">Blog</div>
  <a class="nav-item active" href="dashboard.php"><i class="fas fa-gauge"></i> Dashboard</a>
  <a class="nav-item" href="new.php"><i class="fas fa-pen-to-square"></i> Nouvel article</a>
  <a class="nav-item" href="../index.php" target="_blank"><i class="fas fa-eye"></i> Voir le blog</a>

  <!-- Gestionnaires QR -->


  <div class="sidebar-footer">
    <a class="nav-item logout" href="logout.php"><i class="fas fa-right-from-bracket"></i> Déconnexion</a>
  </div>

</div>

<!-- ══ MAIN ══ -->
<div class="main">

  <!-- Topbar -->
  <div class="topbar">
    <div style="display:flex;align-items:center;gap:14px">
      <button class="hamburger" id="hamburger" aria-label="Menu">
        <i class="fas fa-bars"></i>
      </button>
      <div>
        <div class="topbar-title"><i class="fas fa-gauge"></i> Dashboard</div>
        <div class="topbar-sub"><i class="fas fa-calendar-days"></i> <?= strftime('%A %d %B %Y') ?: date('l d F Y') ?></div>
      </div>
    </div>
    <div class="topbar-right">
      <a class="btn-view-blog" href="../index.php" target="_blank"><i class="fas fa-eye"></i> Voir le blog</a>
      <a class="btn-new" href="new.php"><i class="fas fa-plus"></i> Nouvel article</a>
    </div>
  </div>

  <div class="content">

    <?php if($toast): [$toastType, $toastMsg] = explode('|', $toast, 2); ?>
    <div class="toast <?= $toastType ?>">
      <i class="fas <?= $toastType === 'success' ? 'fa-circle-check' : 'fa-triangle-exclamation' ?>"></i>
      <?= htmlspecialchars($toastMsg) ?>
    </div>
    <?php endif; ?>

    <!-- ══ STATS ══ -->
    <div class="stats-grid">
      <div class="stat-card green">
        <div class="stat-icon green"><i class="fas fa-newspaper"></i></div>
        <div>
          <div class="stat-num"><?= $total ?></div>
          <div class="stat-label">Total articles</div>
          <div class="stat-trend muted"><i class="fas fa-database"></i> Tous statuts</div>
        </div>
      </div>
      <div class="stat-card gold">
        <div class="stat-icon gold"><i class="fas fa-globe"></i></div>
        <div>
          <div class="stat-num"><?= $published ?></div>
          <div class="stat-label">Publiés</div>
          <div class="stat-trend up"><i class="fas fa-check-circle"></i> Visibles sur le blog</div>
        </div>
      </div>
      <div class="stat-card warning">
        <div class="stat-icon warning"><i class="fas fa-file-pen"></i></div>
        <div>
          <div class="stat-num"><?= $drafts ?></div>
          <div class="stat-label">Brouillons</div>
          <div class="stat-trend muted"><i class="fas fa-clock"></i> En attente</div>
        </div>
      </div>
      <div class="stat-card blue">
        <div class="stat-icon blue"><i class="fas fa-calendar-plus"></i></div>
        <div>
          <div class="stat-num"><?= $thisMonth ?></div>
          <div class="stat-label">Ce mois-ci</div>
          <div class="stat-trend muted"><i class="fas fa-chart-line"></i> <?= date('F Y') ?></div>
        </div>
      </div>
    </div>

    <!-- ══ TABLE ══ -->
    <div class="table-card">
      <div class="table-topbar">
        <div class="table-topbar-left">
          <div class="table-title"><i class="fas fa-list"></i> Tous les articles</div>
          <span class="count-pill" id="countPill"><?= $total ?> article<?= $total > 1 ? 's' : '' ?></span>
        </div>
        <div class="table-topbar-right">
          <div class="search-wrap">
            <i class="fas fa-search"></i>
            <input class="search-box" type="text" id="searchInput" placeholder="Rechercher..." oninput="filterTable()" autocomplete="off">
          </div>
          <select class="filter-select" id="filterStatus" onchange="filterTable()">
            <option value="">Tous les statuts</option>
            <option value="pub">Publiés</option>
            <option value="draft">Brouillons</option>
          </select>
        </div>
      </div>

      <?php if(empty($posts)): ?>
      <div class="empty-state">
        <div class="empty-icon"><i class="fas fa-folder-open"></i></div>
        <h3>Aucun article</h3>
        <p>Commencez par créer votre premier article de blog.</p>
        <a class="btn-new" href="new.php"><i class="fas fa-plus"></i> Créer un article</a>
      </div>

      <?php else: ?>
      <div style="overflow-x:auto">
        <table id="postsTable">
          <thead>
            <tr>
              <th onclick="sortTable(0)" data-col="0">#  <span class="sort-icon fas fa-sort"></span></th>
              <th onclick="sortTable(1)" data-col="1">Titre <span class="sort-icon fas fa-sort"></span></th>
              <th>Slug</th>
              <th onclick="sortTable(3)" data-col="3">Statut <span class="sort-icon fas fa-sort"></span></th>
              <th onclick="sortTable(4)" data-col="4">Date <span class="sort-icon fas fa-sort"></span></th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="tableBody">
            <?php foreach($posts as $i => $p): ?>
            <tr data-status="<?= $p['is_published'] ? 'pub' : 'draft' ?>">
              <td style="color:var(--muted);font-size:0.78rem;font-weight:700"><?= $i + 1 ?></td>
              <td>
                <div class="post-title-cell">
                  <strong><?= htmlspecialchars($p['title']) ?></strong>
                  <span><?= round(intval($p['content_len']) / 5 / 200) ?: '—' ?> min de lecture</span>
                </div>
              </td>
              <td>
                <span class="slug-badge" title="<?= htmlspecialchars($p['slug']) ?>">
                  <?= htmlspecialchars($p['slug']) ?>
                </span>
              </td>
              <td>
                <span class="status-badge <?= $p['is_published'] ? 'pub' : 'draft' ?>">
                  <span class="status-dot"></span>
                  <?= $p['is_published'] ? 'Publié' : 'Brouillon' ?>
                </span>
              </td>
              <td style="color:var(--muted);font-size:0.82rem;white-space:nowrap">
                <i class="fas fa-calendar-days" style="margin-right:5px"></i>
                <?= date("d M Y", strtotime($p['created_at'])) ?>
              </td>
              <td>
                <div class="actions-cell">
                  <a class="btn-action view"
                     href="../post.php?slug=<?= htmlspecialchars($p['slug']) ?>"
                     target="_blank">
                    <i class="fas fa-eye"></i> Voir
                  </a>
                  <a class="btn-action edit"
                     href="edit.php?id=<?= (int)$p['id'] ?>">
                    <i class="fas fa-pen"></i> Modifier
                  </a>
                  <button class="btn-action delete"
                          onclick="openDeleteModal(<?= (int)$p['id'] ?>, '<?= addslashes(htmlspecialchars($p['title'])) ?>')">
                    <i class="fas fa-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- Footer pagination -->
      <div class="table-footer">
        <div class="page-info" id="pageInfo"></div>
        <div class="pagination" id="pagination"></div>
      </div>
      <?php endif; ?>
    </div>

  </div><!-- /content -->
</div><!-- /main -->

<!-- ══ MODAL SUPPRESSION ══ -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal-box">
    <div class="modal-icon"><i class="fas fa-trash"></i></div>
    <h2>Supprimer cet article ?</h2>
    <p>« <span id="modalArticleTitle" style="font-weight:700;color:var(--text)"></span> »<br>
       Cette action est <strong>irréversible</strong>. L'article sera définitivement supprimé.</p>
    <div class="modal-actions">
      <button class="btn-cancel" onclick="closeModal()"><i class="fas fa-xmark"></i> Annuler</button>
      <a id="modalConfirmBtn" href="#" class="btn-confirm-del"><i class="fas fa-trash"></i> Supprimer</a>
    </div>
  </div>
</div>

<script>
  /* ═══ FILTER + SORT + PAGINATION ═══ */
  const ROWS_PER_PAGE = 10;
  let currentPage = 1;
  let sortCol = -1, sortAsc = true;

  function getVisibleRows(){
    const q      = document.getElementById('searchInput').value.toLowerCase().trim();
    const status = document.getElementById('filterStatus').value;
    return Array.from(document.querySelectorAll('#tableBody tr')).filter(row => {
      const matchQ      = !q || row.textContent.toLowerCase().includes(q);
      const matchStatus = !status || row.dataset.status === status;
      return matchQ && matchStatus;
    });
  }

  function filterTable(){
    currentPage = 1;
    renderTable();
  }

  function renderTable(){
    const rows  = getVisibleRows();
    const total = rows.length;
    const pages = Math.max(1, Math.ceil(total / ROWS_PER_PAGE));
    if(currentPage > pages) currentPage = pages;
    const start = (currentPage - 1) * ROWS_PER_PAGE;

    Array.from(document.querySelectorAll('#tableBody tr')).forEach(r => r.style.display = 'none');
    rows.forEach((r, i) => r.style.display = (i >= start && i < start + ROWS_PER_PAGE) ? '' : 'none');

    document.getElementById('countPill').textContent = total + ' article' + (total > 1 ? 's' : '');

    const showing = Math.min(total, start + ROWS_PER_PAGE) - start;
    document.getElementById('pageInfo').textContent =
      total === 0 ? 'Aucun résultat' :
      `${start + 1}–${start + showing} sur ${total} article${total > 1 ? 's' : ''}`;

    renderPagination(pages);
  }

  function renderPagination(pages){
    const wrap = document.getElementById('pagination');
    wrap.innerHTML = '';
    if(pages <= 1) return;

    const prev = makeBtn('<i class="fas fa-chevron-left"></i>', currentPage === 1);
    prev.addEventListener('click', () => { if(currentPage > 1){ currentPage--; renderTable(); } });
    wrap.appendChild(prev);

    for(let i = 1; i <= pages; i++){
      const b = makeBtn(i, false, i === currentPage);
      b.addEventListener('click', () => { currentPage = i; renderTable(); });
      wrap.appendChild(b);
    }

    const next = makeBtn('<i class="fas fa-chevron-right"></i>', currentPage === pages);
    next.addEventListener('click', () => { if(currentPage < pages){ currentPage++; renderTable(); } });
    wrap.appendChild(next);
  }

  function makeBtn(label, disabled, active = false){
    const b = document.createElement('button');
    b.className = 'page-btn' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
    b.innerHTML = label; return b;
  }

  /* ═══ TRI COLONNES ═══ */
  function sortTable(col){
    if(sortCol === col) sortAsc = !sortAsc;
    else { sortCol = col; sortAsc = true; }

    document.querySelectorAll('th .sort-icon').forEach(i => {
      i.className = 'sort-icon fas fa-sort';
    });
    const th = document.querySelector(`th[data-col="${col}"]`);
    if(th) {
      th.querySelector('.sort-icon').className = 'sort-icon fas fa-sort-' + (sortAsc ? 'up' : 'down');
      th.classList.add('sorted');
    }

    const tbody = document.getElementById('tableBody');
    const rows  = Array.from(tbody.querySelectorAll('tr'));
    rows.sort((a, b) => {
      const av = a.cells[col]?.innerText.trim().toLowerCase() || '';
      const bv = b.cells[col]?.innerText.trim().toLowerCase() || '';
      return sortAsc ? av.localeCompare(bv) : bv.localeCompare(av);
    });
    rows.forEach(r => tbody.appendChild(r));
    renderTable();
  }

  /* ═══ MODAL SUPPRESSION ═══ */
  function openDeleteModal(id, title){
    document.getElementById('modalArticleTitle').textContent = title;
    document.getElementById('modalConfirmBtn').href = 'delete.php?id=' + id;
    document.getElementById('deleteModal').classList.add('open');
  }
  function closeModal(){
    document.getElementById('deleteModal').classList.remove('open');
  }
  document.getElementById('deleteModal').addEventListener('click', function(e){
    if(e.target === this) closeModal();
  });
  document.addEventListener('keydown', e => { if(e.key === 'Escape') closeModal(); });

  /* ═══ SIDEBAR HAMBURGER ═══ */
  const hamburger = document.getElementById('hamburger');
  const sidebar   = document.getElementById('sidebar');
  hamburger.addEventListener('click', e => {
    e.stopPropagation();
    sidebar.classList.toggle('open');
    hamburger.querySelector('i').className =
      sidebar.classList.contains('open') ? 'fas fa-xmark' : 'fas fa-bars';
  });
  document.addEventListener('click', e => {
    if(!e.target.closest('#sidebar') && !e.target.closest('#hamburger')){
      sidebar.classList.remove('open');
      hamburger.querySelector('i').className = 'fas fa-bars';
    }
  });

  /* ═══ TOAST AUTO-DISMISS ═══ */
  const toast = document.querySelector('.toast');
  if(toast) setTimeout(() => toast.style.display = 'none', 4000);

  /* ═══ INIT ═══ */
  renderTable();
</script>
</body>
</html>