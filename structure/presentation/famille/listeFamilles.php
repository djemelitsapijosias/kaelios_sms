<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Famille.php';
$titrePage='Familles de produits'; Auth::verifier();
$items=(new Famille())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Familles de produits</h1><p class="page-subtitle"><?= count($items) ?> famille(s)</p></div>
  <?php if(Auth::peutEcrire('STOCK')): ?>
  <a href="ajouterFamille.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvelle famille</a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Nom</th><th>Description</th><th>Nb produits</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="5"><div class="empty-state"><i class="bi bi-folder"></i><p>Aucune famille</p></div></td></tr>
    <?php else: foreach($items as $f): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($f['code_famille']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($f['nom_famille']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($f['description']??'—') ?></td>
      <td><span class="badge badge-brand"><?= $f['nb_produits']??0 ?></span></td>
      <td class="td-actions">
        <?php if(Auth::peutEcrire('STOCK')): ?>
        <a href="modifierFamille.php?id=<?= $f['id_famille'] ?>" class="btn btn-icon edit"><i class="bi bi-pencil"></i></a>
        <?php endif; ?>
        <?php if(Auth::peutSupprimer('STOCK')): ?>
        <a href="<?= BASE_URL ?>/structure/traitement/famille/supprimerFamille.php?id=<?= $f['id_famille'] ?>" class="btn btn-icon delete btn-supprimer"><i class="bi bi-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
