<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Role.php';
$titrePage='Rôles et permissions'; Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
$items=(new Role())->tousAvecPermissions();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Rôles et permissions</h1></div>
  <a href="ajouterRole.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau rôle</a>
</div>
<div class="card">
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Nom</th><th>Description</th><th>Permissions</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?><tr><td colspan="5"><div class="empty-state"><i class="bi bi-shield-lock"></i><p>Aucun rôle</p></div></td></tr>
    <?php else: foreach($items as $r): ?>
    <tr>
      <td class="td-mono fw-600"><?= htmlspecialchars($r['code_role']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($r['nom_role']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($r['description']??'—') ?></td>
      <td><?php
        $perms=array_filter(explode(',', $r['permissions']??''));
        foreach(array_slice($perms,0,5) as $p): ?>
        <span class="badge badge-draft" style="margin:2px;"><?= htmlspecialchars(trim($p)) ?></span>
        <?php endforeach;
        if(count($perms)>5) echo '<span class="badge badge-draft">+'.( count($perms)-5).' autres</span>';
      ?></td>
      <td class="td-actions">
        <a href="modifierRole.php?id=<?= $r['id_role'] ?>" class="btn btn-icon edit"><i class="bi bi-pencil"></i></a>
        <?php if(Auth::estSuperAdmin()): ?>
        <a href="<?= BASE_URL ?>/utilisateurs/traitement/role/supprimerRole.php?id=<?= $r['id_role'] ?>" class="btn btn-icon delete btn-supprimer"><i class="bi bi-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
