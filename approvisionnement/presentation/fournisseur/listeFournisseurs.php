<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/Fournisseur.php';
$titrePage = 'Fournisseurs';
Auth::verifier();
$model = new Fournisseur();
$items = $model->tous();
include BASE_PATH . '/common/Header.php';
include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Fournisseurs</h1><p class="page-subtitle"><?= count($items) ?> fournisseur(s)</p></div>
  <?php if(Auth::peutEcrire('APPRO')): ?>
  <a href="ajouterFournisseur.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau</a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher un fournisseur..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Nom</th><th>Téléphone</th><th>Email</th><th>Contact</th><th>Conditions</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="8"><div class="empty-state"><i class="bi bi-truck"></i><p>Aucun fournisseur</p></div></td></tr>
    <?php else: foreach($items as $f): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($f['code_fournisseur']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($f['nom_fournisseur']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($f['telephone'] ?? '—') ?></td>
      <td class="td-muted"><?= htmlspecialchars($f['email'] ?? '—') ?></td>
      <td><?= htmlspecialchars($f['contact'] ?? '—') ?></td>
      <td class="td-muted"><?= htmlspecialchars($f['conditions_paiement'] ?? '—') ?></td>
      <td><span class="badge <?= $f['actif'] ? 'badge-success':'badge-draft' ?>"><?= $f['actif']?'Actif':'Inactif' ?></span></td>
      <td class="td-actions">
        <a href="detailFournisseur.php?id=<?= $f['id_fournisseur'] ?>" class="btn btn-icon view" title="Détail"><i class="bi bi-eye"></i></a>
        <?php if(Auth::peutEcrire('APPRO')): ?>
        <a href="modifierFournisseur.php?id=<?= $f['id_fournisseur'] ?>" class="btn btn-icon edit" title="Modifier"><i class="bi bi-pencil"></i></a>
        <?php endif; ?>
        <?php if(Auth::peutSupprimer('APPRO')): ?>
        <a href="<?= BASE_URL ?>/approvisionnement/traitement/fournisseur/supprimerFournisseur.php?id=<?= $f['id_fournisseur'] ?>" class="btn btn-icon delete btn-supprimer"><i class="bi bi-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
