<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Utilisateur.php';
require_once BASE_PATH . '/utilisateurs/model/Role.php';
require_once BASE_PATH . '/utilisateurs/model/Groupe.php';
$titrePage = 'Modifier utilisateur'; Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
$id=(int)Utils::get('id'); $u=(new Utilisateur())->parId($id);
if(!$u){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('utilisateurs/presentation/utilisateur/listeUtilisateurs.php'); }
$roles=(new Role())->tous(); $groupes=(new Groupe())->tous();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Modifier utilisateur</h1><p class="page-subtitle"><?= htmlspecialchars($u['login']) ?></p></div>
  <a href="listeUtilisateurs.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:820px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/utilisateurs/traitement/utilisateur/modifierUtilisateur.php">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="form-grid form-grid-2">
    <div><label class="form-label">Prénom *</label><input type="text" name="prenom" class="form-control" required value="<?= htmlspecialchars($u['prenom']) ?>"></div>
    <div><label class="form-label">Nom *</label><input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($u['nom']) ?>"></div>
    <div><label class="form-label">Login *</label><input type="text" name="login" class="form-control" required value="<?= htmlspecialchars($u['login']) ?>"></div>
    <div><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($u['email']??'') ?>"></div>
    <div><label class="form-label">Nouveau mot de passe</label><input type="password" name="nouveau_mdp" class="form-control" minlength="6" placeholder="Laisser vide = inchangé" autocomplete="new-password"></div>
    <div><label class="form-label">Téléphone</label><input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($u['telephone']??'') ?>"></div>
    <div><label class="form-label">Rôle *</label>
      <select name="id_role" class="form-select" required>
        <?php foreach($roles as $r): ?>
        <option value="<?= $r['id_role'] ?>" <?= $u['id_role']==$r['id_role']?'selected':'' ?>><?= htmlspecialchars($r['code_role'].' — '.$r['nom_role']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Groupe</label>
      <select name="id_groupe" class="form-select">
        <option value="">— Aucun —</option>
        <?php foreach($groupes as $g): ?>
        <option value="<?= $g['id_groupe'] ?>" <?= $u['id_groupe']==$g['id_groupe']?'selected':'' ?>><?= htmlspecialchars($g['nom_groupe']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Statut</label>
      <select name="actif" class="form-select">
        <option value="1" <?= $u['actif']?'selected':'' ?>>Actif</option>
        <option value="0" <?= !$u['actif']?'selected':'' ?>>Inactif / Désactivé</option>
      </select></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeUtilisateurs.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
