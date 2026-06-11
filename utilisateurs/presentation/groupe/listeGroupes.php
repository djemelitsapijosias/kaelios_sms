<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Groupe.php';
$titrePage='Groupes'; Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
$items=(new Groupe())->tous();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Groupes d'utilisateurs</h1><p class="page-subtitle"><?= count($items) ?> groupe(s)</p></div>
  <a href="ajouterGroupe.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau groupe</a>
</div>
<div class="card">
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Nom</th><th>Description</th><th>Nb membres</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?><tr><td colspan="5"><div class="empty-state"><i class="bi bi-diagram-3"></i><p>Aucun groupe</p></div></td></tr>
    <?php else: foreach($items as $g): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($g['code_groupe']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($g['nom_groupe']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($g['description']??'—') ?></td>
      <td><span class="badge badge-brand"><?= $g['nb_membres']??0 ?></span></td>
      <td class="td-actions">
        <a href="modifierGroupe.php?id=<?= $g['id_groupe'] ?>" class="btn btn-icon edit"><i class="bi bi-pencil"></i></a>
        <a href="<?= BASE_URL ?>/utilisateurs/traitement/groupe/supprimerGroupe.php?id=<?= $g['id_groupe'] ?>" class="btn btn-icon delete btn-supprimer"><i class="bi bi-trash"></i></a>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
