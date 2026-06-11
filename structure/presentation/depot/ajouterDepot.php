<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

$titrePage='Nouveau dépôt'; Auth::verifier();
if(!Auth::peutEcrire('STOCK')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouveau dépôt</h1></div>
  <a href="listeDepots.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:700px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/structure/traitement/depot/ajouterDepot.php">
  <div class="form-grid form-grid-2">
    <div><label class="form-label">Code *</label><input type="text" name="code_depot" class="form-control" required placeholder="DEP-001"></div>
    <div><label class="form-label">Nom *</label><input type="text" name="nom_depot" class="form-control" required></div>
    <div><label class="form-label">Responsable</label><input type="text" name="responsable" class="form-control"></div>
    <div><label class="form-label">Téléphone</label><input type="text" name="telephone" class="form-control"></div>
    <div style="grid-column:span 2"><label class="form-label">Adresse</label><textarea name="adresse" class="form-control" rows="2"></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeDepots.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
