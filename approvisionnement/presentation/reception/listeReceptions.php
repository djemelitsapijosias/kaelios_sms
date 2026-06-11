<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/Reception.php';
$titrePage = 'Réceptions'; Auth::verifier();
$items = (new Reception())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Réceptions</h1><p class="page-subtitle"><?= count($items) ?> réception(s)</p></div>
  <?php if(Auth::peutEcrire('APPRO')): ?>
  <a href="ajouterReception.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvelle réception</a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>N° Réception</th><th>N° Commande</th><th>Fournisseur</th><th>Dépôt</th><th>Date</th><th>Agent</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-inbox-fill"></i><p>Aucune réception</p></div></td></tr>
    <?php else: foreach($items as $r): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($r['numero_reception']??'—') ?></td>
      <td class="td-mono"><?= htmlspecialchars($r['numero_commande']??'—') ?></td>
      <td class="fw-600"><?= htmlspecialchars($r['nom_fournisseur']??'—') ?></td>
      <td><?= htmlspecialchars($r['nom_depot']??'—') ?></td>
      <td><?= Utils::formaterDate(substr($r['date_reception'],0,10)) ?></td>
      <td><?= htmlspecialchars($r['prenom_agent'].' '.$r['nom_agent']) ?></td>
      <td class="td-actions">
        <a href="detailReception.php?id=<?= $r['id_reception'] ?>" class="btn btn-icon view"><i class="bi bi-eye"></i></a>
        <a href="imprimerReception.php?id=<?= $r['id_reception'] ?>" class="btn btn-icon pdf" target="_blank"><i class="bi bi-file-pdf"></i></a>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
