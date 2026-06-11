<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Retour.php';
$titrePage='Retours'; Auth::verifier();
$items=(new Retour())->tous();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Retours clients</h1><p class="page-subtitle"><?= count($items) ?> retour(s)</p></div>
  <?php if(Auth::peutEcrire('VENTE')): ?>
  <a href="ajouterRetour.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau retour</a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>N° Retour</th><th>Commande</th><th>Client</th><th>Dépôt</th><th>Date</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-arrow-return-left"></i><p>Aucun retour</p></div></td></tr>
    <?php else: foreach($items as $r): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($r['numero_retour']??'—') ?></td>
      <td class="td-mono"><?= htmlspecialchars($r['numero_commande']??'—') ?></td>
      <td class="fw-600"><?= htmlspecialchars($r['nom_client']??'—') ?></td>
      <td><?= htmlspecialchars($r['nom_depot']??'—') ?></td>
      <td><?= Utils::formaterDate(substr($r['date_retour'],0,10)) ?></td>
      <td><span class="badge badge-<?= Utils::statutBadge($r['statut']??'en_attente') ?>"><?= Utils::statutLabel($r['statut']??'en_attente') ?></span></td>
      <td class="td-actions">
        <a href="detailRetour.php?id=<?= $r['id_retour'] ?>" class="btn btn-icon view"><i class="bi bi-eye"></i></a>
        <?php if(Auth::peutEcrire('VENTE') && ($r['statut']??'en_attente')==='en_attente'): ?>
        <a href="<?= BASE_URL ?>/ventes/traitement/retour/validerRetour.php?id=<?= $r['id_retour'] ?>" class="btn btn-icon pay" title="Valider"><i class="bi bi-check-circle"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
