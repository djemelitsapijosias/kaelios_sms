<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Utilisateur.php';
$titrePage = 'Utilisateurs'; Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
$items = (new Utilisateur())->tous();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Utilisateurs</h1><p class="page-subtitle"><?= count($items) ?> utilisateur(s)</p></div>
  <a href="ajouterUtilisateur.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvel utilisateur</a>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Login</th><th>Nom complet</th><th>Email</th><th>Rôle</th><th>Groupe</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?><tr><td colspan="7"><div class="empty-state"><i class="bi bi-person-gear"></i><p>Aucun utilisateur</p></div></td></tr>
    <?php else: foreach($items as $u): ?>
    <tr>
      <td class="td-mono fw-600"><?= htmlspecialchars($u['login']) ?></td>
      <td><?= htmlspecialchars($u['prenom'].' '.$u['nom']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($u['email']??'—') ?></td>
      <td><span class="badge badge-brand"><?= htmlspecialchars($u['code_role']??'—') ?></span></td>
      <td class="td-muted"><?= htmlspecialchars($u['code_groupe']??'—') ?></td>
      <td><span class="badge <?= $u['actif']?'badge-success':'badge-draft' ?>"><?= $u['actif']?'Actif':'Inactif' ?></span></td>
      <td class="td-actions">
        <a href="modifierUtilisateur.php?id=<?= $u['id_utilisateur'] ?>" class="btn btn-icon edit"><i class="bi bi-pencil"></i></a>
        <?php if($u['id_utilisateur']!=Session::getId()): ?>
        <a href="<?= BASE_URL ?>/utilisateurs/traitement/utilisateur/supprimerUtilisateur.php?id=<?= $u['id_utilisateur'] ?>" class="btn btn-icon delete btn-supprimer"><i class="bi bi-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
