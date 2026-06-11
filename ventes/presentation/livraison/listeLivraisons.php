<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Livraison.php';
$titrePage='Livraisons'; Auth::verifier();
$items=(new Livraison())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Livraisons</h1><p class="page-subtitle"><?= count($items) ?> livraison(s)</p></div>
  <?php if(Auth::peutEcrire('VENTE')): ?>
  <a href="ajouterLivraison.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvelle livraison</a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>N° Livraison</th><th>Commande</th><th>Client</th><th>Dépôt</th><th>Date</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-bicycle"></i><p>Aucune livraison</p></div></td></tr>
    <?php else: foreach($items as $l): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($l['numero_livraison']??'—') ?></td>
      <td class="td-mono"><?= htmlspecialchars($l['numero_commande']??'—') ?></td>
      <td class="fw-600"><?= htmlspecialchars($l['nom_client']??'—') ?></td>
      <td><?= htmlspecialchars($l['nom_depot']??'—') ?></td>
      <td><?= Utils::formaterDate(substr($l['date_livraison'],0,10)) ?></td>
      <td><span class="badge badge-<?= Utils::statutBadge($l['statut']??'livrée') ?>"><?= Utils::statutLabel($l['statut']??'livrée') ?></span></td>
      <td class="td-actions">
        <a href="detailLivraison.php?id=<?= $l['id_livraison'] ?>" class="btn btn-icon view"><i class="bi bi-eye"></i></a>
        <a href="imprimerLivraison.php?id=<?= $l['id_livraison'] ?>" class="btn btn-icon pdf" target="_blank"><i class="bi bi-file-pdf"></i></a>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
