<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Role.php';
require_once BASE_PATH . '/utilisateurs/model/Groupe.php';
$titrePage = 'Nouvel utilisateur'; Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
$roles  = (new Role())->tous();
$groupes= (new Groupe())->tous();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouvel utilisateur</h1></div>
  <a href="listeUtilisateurs.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:820px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/utilisateurs/traitement/utilisateur/ajouterUtilisateur.php">
  <div class="form-grid form-grid-2">
    <div><label class="form-label">Prénom *</label><input type="text" name="prenom" class="form-control" required></div>
    <div><label class="form-label">Nom *</label><input type="text" name="nom" class="form-control" required></div>
    <div><label class="form-label">Login *</label><input type="text" name="login" class="form-control" required placeholder="identifiant de connexion" autocomplete="off"></div>
    <div><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
    <div><label class="form-label">Mot de passe *</label><input type="password" name="mot_de_passe" class="form-control" required minlength="6" autocomplete="new-password"></div>
    <div><label class="form-label">Confirmer MDP *</label><input type="password" name="confirmer_mdp" class="form-control" required minlength="6" autocomplete="new-password"></div>
    <div><label class="form-label">Rôle *</label>
      <select name="id_role" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($roles as $r): ?>
        <option value="<?= $r['id_role'] ?>"><?= htmlspecialchars($r['code_role'].' — '.$r['nom_role']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Groupe</label>
      <select name="id_groupe" class="form-select">
        <option value="">— Aucun —</option>
        <?php foreach($groupes as $g): ?>
        <option value="<?= $g['id_groupe'] ?>"><?= htmlspecialchars($g['nom_groupe']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Téléphone</label><input type="text" name="telephone" class="form-control"></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeUtilisateurs.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Créer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
