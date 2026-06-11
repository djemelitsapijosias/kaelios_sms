<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

$titrePage='Nouvelle catégorie client'; Auth::verifier();
if(!Auth::peutEcrire('STOCK')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouvelle catégorie client</h1></div>
  <a href="listeCategories.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:600px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/structure/traitement/categorie_client/ajouterCategorie.php">
  <div class="form-grid">
    <div><label class="form-label">Nom *</label><input type="text" name="nom_categorie" class="form-control" required placeholder="ex: VIP, Grossiste..."></div>
    <div><label class="form-label">Remise par défaut (%)</label><input type="number" name="remise_defaut" class="form-control" step="0.01" min="0" max="100" value="0"></div>
    <div><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeCategories.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
