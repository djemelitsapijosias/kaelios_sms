<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/CategorieClient.php';
$titrePage='Catégories clients'; Auth::verifier();
$items=(new CategorieClient())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Catégories clients</h1><p class="page-subtitle"><?= count($items) ?> catégorie(s)</p></div>
  <?php if(Auth::peutEcrire('STOCK')): ?>
  <a href="ajouterCategorie.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvelle catégorie</a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Nom</th><th>Description</th><th>Remise (%)</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="4"><div class="empty-state"><i class="bi bi-tags"></i><p>Aucune catégorie</p></div></td></tr>
    <?php else: foreach($items as $c): ?>
    <tr>
      <td class="fw-600"><?= htmlspecialchars($c['nom_categorie']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($c['description']??'—') ?></td>
      <td><?= $c['remise_defaut']??0 ?>%</td>
      <td class="td-actions">
        <?php if(Auth::peutEcrire('STOCK')): ?>
        <a href="modifierCategorie.php?id=<?= $c['id_categorie_client'] ?>" class="btn btn-icon edit"><i class="bi bi-pencil"></i></a>
        <?php endif; ?>
        <?php if(Auth::peutSupprimer('STOCK')): ?>
        <a href="<?= BASE_URL ?>/structure/traitement/categorie_client/supprimerCategorie.php?id=<?= $c['id_categorie_client'] ?>" class="btn btn-icon delete btn-supprimer"><i class="bi bi-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
