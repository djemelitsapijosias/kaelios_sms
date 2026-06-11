<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

$titrePage='Nouveau groupe'; Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header"><div><h1 class="page-title">Nouveau groupe</h1></div>
  <a href="listeGroupes.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a></div>
<div class="card" style="max-width:600px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/utilisateurs/traitement/groupe/ajouterGroupe.php">
  <div class="form-grid">
    <div><label class="form-label">Code *</label><input type="text" name="code_groupe" class="form-control" required placeholder="GRP-VENTE"></div>
    <div><label class="form-label">Nom *</label><input type="text" name="nom_groupe" class="form-control" required></div>
    <div><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeGroupes.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
