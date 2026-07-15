<?php
$current = basename($_SERVER['PHP_SELF']);
function isActive($page, $current) {
    return $page === $current ? 'active' : '';
}
?>

<!-- ===== HEADER ===== -->
<header class="site-header">
  <a href="/index.html">
    <img
      src="/images/logo1.png"
      alt="Logo du Centre"
      class="site-logo"
    />
  </a>
</header>

<!-- ===== NAV ===== -->
<nav class="main-nav" aria-label="Navigation principale">
  <button class="nav-toggle" aria-expanded="false" aria-controls="nav-inner" aria-label="Menu">
    <i class="fas fa-bars"></i>
  </button>

  <div class="nav-inner" id="nav-inner">
    <ul class="nav-list">
      <li>
        <a href="/index.html" class="<?= isActive('index.html', $current) ?>">
          <i class="fas fa-house"></i> Accueil
        </a>
      </li>

      <li>
        <a href="/prodchimie.html" class="<?= isActive('prodchimie.html', $current) ?>">
          <i class="fas fa-flask"></i> Produits Chimiques
        </a>
      </li>

      <li>
        <a href="/gestmat.html" class="<?= isActive('gestmat.html', $current) ?>">
          <i class="fas fa-microscope"></i> Matériels
        </a>
      </li>

      <li>
        <a href="/securite.html" class="<?= isActive('securite.html', $current) ?>">
          <i class="fas fa-shield-halved"></i> Sécurité
        </a>
      </li>

      <li>
        <a href="/dechets.html" class="<?= isActive('dechets.html', $current) ?>">
          <i class="fas fa-recycle"></i> Déchets
        </a>
      </li>

      <li>
        <a href="/blog/" class="<?= strpos($_SERVER['REQUEST_URI'], '/blog') !== false ? 'active' : '' ?>">
          <i class="fas fa-newspaper"></i> Blog
        </a>
      </li>
    </ul>
  </div>
</nav>