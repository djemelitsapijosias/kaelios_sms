<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Auth.php';
$role = Session::getRole();
$uri  = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
$active = fn(string $f): string => str_contains($uri, $f) ? ' active' : '';
$initiales  = Session::getInitiales();
$nomComplet = Session::getNomComplet();
?>
<!-- Bouton toggle mobile -->
<button class="sidebar-mobile-toggle" id="sidebarToggle" aria-label="Menu">
  <i class="bi bi-list"></i>
</button>
<!-- Overlay mobile -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="app-shell">
<aside class="sidebar" id="sidebar">
  <a href="<?= BASE_URL ?>/index.php" class="sidebar-brand">
    <div class="sidebar-brand-icon"><i class="bi bi-boxes"></i></div>
    <div class="sidebar-brand-text">
      <span class="name">Kaelios</span>
      <span class="sub">Gestion de Stock</span>
    </div>
  </a>

  <nav class="sidebar-nav">

    <?php if (Auth::peutLire('STOCK')): ?>
    <div class="nav-section">
      <ul class="nav-item">
        <li>
          <a class="nav-link<?= $active('/index.php') ?>" href="<?= BASE_URL ?>/index.php">
            <i class="bi bi-grid-1x2"></i> Tableau de bord
          </a>
        </li>
      </ul>
    </div>
    <?php endif; ?>

    <?php if (Auth::peutLire('APPRO')): ?>
    <div class="nav-section">
      <button class="nav-group-toggle" data-target="nav-appro">
        <span>Approvisionnement</span>
        <i class="bi bi-chevron-down toggle-arrow"></i>
      </button>
      <div class="nav-group-body" id="nav-appro">
        <ul>
          <li class="nav-item">
            <a class="nav-link<?= $active('/approvisionnement/presentation/fournisseur/') ?>" href="<?= BASE_URL ?>/approvisionnement/presentation/fournisseur/listeFournisseurs.php">
              <i class="bi bi-truck"></i> Fournisseurs
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/approvisionnement/presentation/commande/') ?>" href="<?= BASE_URL ?>/approvisionnement/presentation/commande/listeCommandes.php">
              <i class="bi bi-cart3"></i> Commandes achat
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/approvisionnement/presentation/reception/') ?>" href="<?= BASE_URL ?>/approvisionnement/presentation/reception/listeReceptions.php">
              <i class="bi bi-inbox-fill"></i> Réceptions
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/approvisionnement/presentation/facture/') ?>" href="<?= BASE_URL ?>/approvisionnement/presentation/facture/listeFactures.php">
              <i class="bi bi-file-earmark-text"></i> Factures fourn.
            </a>
          </li>
        </ul>
      </div>
    </div>
    <?php endif; ?>

    <?php if (Auth::peutLire('VENTE')): ?>
    <div class="nav-section">
      <button class="nav-group-toggle" data-target="nav-ventes">
        <span>Ventes</span>
        <i class="bi bi-chevron-down toggle-arrow"></i>
      </button>
      <div class="nav-group-body" id="nav-ventes">
        <ul>
          <li class="nav-item">
            <a class="nav-link<?= $active('/ventes/presentation/caisse/') ?>" href="<?= BASE_URL ?>/ventes/presentation/caisse/caisse.php">
              <i class="bi bi-bag-check"></i> Caisse (POS)
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/ventes/presentation/client/') ?>" href="<?= BASE_URL ?>/ventes/presentation/client/listeClients.php">
              <i class="bi bi-people"></i> Clients
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/ventes/presentation/commande/') ?>" href="<?= BASE_URL ?>/ventes/presentation/commande/listeCommandes.php">
              <i class="bi bi-receipt"></i> Commandes vente
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/ventes/presentation/livraison/') ?>" href="<?= BASE_URL ?>/ventes/presentation/livraison/listeLivraisons.php">
              <i class="bi bi-bicycle"></i> Livraisons
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/ventes/presentation/facture/') ?>" href="<?= BASE_URL ?>/ventes/presentation/facture/listeFactures.php">
              <i class="bi bi-file-earmark-check"></i> Factures clients
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/ventes/presentation/paiement/') ?>" href="<?= BASE_URL ?>/ventes/presentation/paiement/listePaiements.php">
              <i class="bi bi-cash-coin"></i> Paiements
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/ventes/presentation/retour/') ?>" href="<?= BASE_URL ?>/ventes/presentation/retour/listeRetours.php">
              <i class="bi bi-arrow-return-left"></i> Retours
            </a>
          </li>
        </ul>
      </div>
    </div>
    <?php endif; ?>

    <?php if (Auth::peutLire('STOCK')): ?>
    <div class="nav-section">
      <button class="nav-group-toggle" data-target="nav-stock">
        <span>Catalogue &amp; Stock</span>
        <i class="bi bi-chevron-down toggle-arrow"></i>
      </button>
      <div class="nav-group-body" id="nav-stock">
        <ul>
          <li class="nav-item">
            <a class="nav-link<?= $active('/structure/presentation/produit/') ?>" href="<?= BASE_URL ?>/structure/presentation/produit/listeProduits.php">
              <i class="bi bi-box"></i> Produits
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= str_contains($uri, '/structure/presentation/stock/listeStock') ? ' active' : '' ?>" href="<?= BASE_URL ?>/structure/presentation/stock/listeStock.php">
              <i class="bi bi-archive"></i> État du stock
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/structure/presentation/famille/') ?>" href="<?= BASE_URL ?>/structure/presentation/famille/listeFamilles.php">
              <i class="bi bi-folder"></i> Familles
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/structure/presentation/depot/') ?>" href="<?= BASE_URL ?>/structure/presentation/depot/listeDepots.php">
              <i class="bi bi-building"></i> Dépôts
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/structure/presentation/categorie_client/') ?>" href="<?= BASE_URL ?>/structure/presentation/categorie_client/listeCategories.php">
              <i class="bi bi-tags"></i> Cat. clients
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="nav-section">
      <button class="nav-group-toggle" data-target="nav-rapports">
        <span>Rapports</span>
        <i class="bi bi-chevron-down toggle-arrow"></i>
      </button>
      <div class="nav-group-body" id="nav-rapports">
        <ul>
          <li class="nav-item">
            <a class="nav-link<?= $active('/structure/presentation/rapport/rapportAchats') ?>" href="<?= BASE_URL ?>/structure/presentation/rapport/rapportAchats.php">
              <i class="bi bi-bar-chart"></i> Achats
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/structure/presentation/rapport/rapportVentes') ?>" href="<?= BASE_URL ?>/structure/presentation/rapport/rapportVentes.php">
              <i class="bi bi-graph-up-arrow"></i> Ventes
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/structure/presentation/rapport/rapportStock') ?>" href="<?= BASE_URL ?>/structure/presentation/rapport/rapportStock.php">
              <i class="bi bi-clipboard-data"></i> Stock
            </a>
          </li>
        </ul>
      </div>
    </div>
    <?php endif; ?>

    <?php if (Auth::estAdmin()): ?>
    <div class="nav-section">
      <button class="nav-group-toggle" data-target="nav-admin">
        <span>Administration</span>
        <i class="bi bi-chevron-down toggle-arrow"></i>
      </button>
      <div class="nav-group-body" id="nav-admin">
        <ul>
          <li class="nav-item">
            <a class="nav-link<?= $active('/utilisateurs/presentation/utilisateur/') ?>" href="<?= BASE_URL ?>/utilisateurs/presentation/utilisateur/listeUtilisateurs.php">
              <i class="bi bi-person-gear"></i> Utilisateurs
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/utilisateurs/presentation/role/') ?>" href="<?= BASE_URL ?>/utilisateurs/presentation/role/listeRoles.php">
              <i class="bi bi-shield-lock"></i> Rôles & permissions
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= $active('/utilisateurs/presentation/groupe/') ?>" href="<?= BASE_URL ?>/utilisateurs/presentation/groupe/listeGroupes.php">
              <i class="bi bi-diagram-3"></i> Groupes
            </a>
          </li>
        </ul>
      </div>
    </div>
    <?php endif; ?>

  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-user">
      <div class="sidebar-avatar"><?= htmlspecialchars($initiales) ?></div>
      <div class="sidebar-user-info">
        <span class="uname"><?= htmlspecialchars($nomComplet) ?></span>
        <span class="urole"><?= htmlspecialchars(Session::getRole() ?? '') ?></span>
      </div>
    </div>
    <a href="<?= BASE_URL ?>/utilisateurs/presentation/utilisateur/monProfil.php" class="btn-logout" style="margin-bottom:6px;border-color:rgba(99,102,241,0.3);background:rgba(99,102,241,0.08);color:#a5b4fc;">
      <i class="bi bi-person-circle"></i> Mon profil
    </a>
    <a href="<?= BASE_URL ?>/utilisateurs/traitement/auth/logout.php" class="btn-logout">
      <i class="bi bi-box-arrow-right"></i> Déconnexion
    </a>
  </div>
</aside>

<div class="main-wrapper">
  <header class="topbar">
    <div class="topbar-left">
      <nav class="page-breadcrumb">
        <?php if (isset($breadcrumb)): ?>
          <?php foreach ($breadcrumb as $i => $bc): ?>
            <?php if ($i < count($breadcrumb) - 1): ?>
              <a href="<?= htmlspecialchars($bc['url']) ?>"><?= htmlspecialchars($bc['label']) ?></a>
              <span class="bc-sep"><i class="bi bi-chevron-right" style="font-size:10px;"></i></span>
            <?php else: ?>
              <span class="bc-current"><?= htmlspecialchars($bc['label']) ?></span>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php else: ?>
          <span class="bc-current"><?= htmlspecialchars($titrePage ?? 'Dashboard') ?></span>
        <?php endif; ?>
      </nav>
    </div>
    <div class="topbar-right">
      <span class="topbar-date"><i class="bi bi-calendar3"></i> <?= date('d/m/Y') ?></span>
    </div>
  </header>
  <main class="page-content">
<?php
// Auto-expand the active group
$autoExpand = "
<script>
(function(){
  var uri = " . json_encode($uri) . ";
  var groups = {
    'nav-appro':    '/approvisionnement/',
    'nav-ventes':   '/ventes/',
    'nav-stock':    '/structure/',
    'nav-rapports': '/rapport/',
    'nav-admin':    '/utilisateurs/'
  };
  Object.keys(groups).forEach(function(id){
    var body = document.getElementById(id);
    var btn  = body ? body.previousElementSibling : null;
    if (!body || !btn) return;
    if (uri.indexOf(groups[id]) === -1) {
      body.classList.add('collapsed');
      btn.classList.add('collapsed');
    }
  });

  // Toggle dropdowns
  document.querySelectorAll('.nav-group-toggle').forEach(function(btn){
    btn.addEventListener('click', function(){
      var target = document.getElementById(this.dataset.target);
      if (!target) return;
      target.classList.toggle('collapsed');
      this.classList.toggle('collapsed');
    });
  });

  // Mobile sidebar
  var sidebar  = document.getElementById('sidebar');
  var overlay  = document.getElementById('sidebarOverlay');
  var toggle   = document.getElementById('sidebarToggle');
  if (toggle) {
    toggle.addEventListener('click', function(){
      sidebar.classList.toggle('open');
      overlay.classList.toggle('open');
    });
  }
  if (overlay) {
    overlay.addEventListener('click', function(){
      sidebar.classList.remove('open');
      overlay.classList.remove('open');
    });
  }
})();
</script>
";
echo $autoExpand;
?>