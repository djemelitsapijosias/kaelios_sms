<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Depot.php';
$titrePage='Dépôts'; Auth::verifier();
$items=(new Depot())->tous();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Dépôts</h1><p class="page-subtitle"><?= count($items) ?> dépôt(s)</p></div>
  <?php if(Auth::peutEcrire('STOCK')): ?>
  <a href="ajouterDepot.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau dépôt</a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Nom</th><th>Adresse</th><th>Responsable</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="6"><div class="empty-state"><i class="bi bi-building"></i><p>Aucun dépôt</p></div></td></tr>
    <?php else: foreach($items as $d): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($d['code_depot']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($d['nom_depot']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($d['adresse']??'—') ?></td>
      <td><?= htmlspecialchars($d['responsable']??'—') ?></td>
      <td><span class="badge <?= $d['actif']?'badge-success':'badge-draft' ?>"><?= $d['actif']?'Actif':'Inactif' ?></span></td>
      <td class="td-actions">
        <?php if(Auth::peutEcrire('STOCK')): ?>
        <a href="modifierDepot.php?id=<?= $d['id_depot'] ?>" class="btn btn-icon edit"><i class="bi bi-pencil"></i></a>
        <?php endif; ?>
        <?php if(Auth::peutSupprimer('STOCK')): ?>
        <a href="<?= BASE_URL ?>/structure/traitement/depot/supprimerDepot.php?id=<?= $d['id_depot'] ?>" class="btn btn-icon delete btn-supprimer"><i class="bi bi-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
