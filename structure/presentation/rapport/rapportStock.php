<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Stock.php';
$titrePage = 'Rapport de stock'; Auth::verifier();
$model  = new Stock();
$items  = $model->tout();
$stats  = $model->statistiques();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Rapport de stock</h1></div>
  <a href="<?= BASE_URL ?>/structure/presentation/stock/listeStock.php" class="btn btn-secondary"><i class="bi bi-archive"></i> Voir le stock</a>
</div>
<div class="stats-grid" style="grid-template-columns:repeat(5,1fr);margin-bottom:20px;">
  <div class="stat-card brand"><div><div class="stat-value"><?= $stats['total_produits']??0 ?></div><div class="stat-label">Produits</div></div></div>
  <div class="stat-card info"><div><div class="stat-value"><?= number_format($stats['total_unites']??0) ?></div><div class="stat-label">Unités totales</div></div></div>
  <div class="stat-card success"><div><div class="stat-value"><?= $stats['normaux']??0 ?></div><div class="stat-label">Niveaux normaux</div></div></div>
  <div class="stat-card warning"><div><div class="stat-value"><?= $stats['faibles']??0 ?></div><div class="stat-label">Niveaux faibles</div></div></div>
  <div class="stat-card danger"><div><div class="stat-value"><?= ($stats['critiques']??0)+($stats['ruptures']??0) ?></div><div class="stat-label">Critiques/Ruptures</div></div></div>
</div>
<div class="card">
  <div class="card-header"><span class="card-title"><i class="bi bi-clipboard-data"></i> Inventaire complet</span></div>
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Produit</th><th>Famille</th><th>Dépôt</th><th>Quantité</th><th>Stock min.</th><th>Valeur stock</th><th>État</th></tr></thead>
    <tbody>
    <?php foreach($items as $s): $valeur=(float)($s['quantite']??0)*(float)($s['prix_achat']??0); ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($s['code_produit']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($s['nom_produit']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($s['nom_famille']??'—') ?></td>
      <td><?= htmlspecialchars($s['nom_depot']) ?></td>
      <td class="fw-600"><?= $s['quantite']??0 ?></td>
      <td class="td-muted"><?= $s['stock_min']??0 ?></td>
      <td><?= Utils::formaterMontant($valeur) ?></td>
      <td><span class="badge badge-<?= Utils::statutBadge($s['etat_stock']??'normal') ?>"><?= Utils::statutLabel($s['etat_stock']??'normal') ?></span></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
