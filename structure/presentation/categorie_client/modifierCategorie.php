<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/CategorieClient.php';
$titrePage='Modifier catégorie'; Auth::verifier();
if(!Auth::peutEcrire('STOCK')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$id=(int)Utils::get('id'); $c=(new CategorieClient())->parId($id);
if(!$c){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('structure/presentation/categorie_client/listeCategories.php'); }
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Modifier catégorie</h1></div>
  <a href="listeCategories.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:600px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/structure/traitement/categorie_client/modifierCategorie.php">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="form-grid">
    <div><label class="form-label">Nom *</label><input type="text" name="nom_categorie" class="form-control" required value="<?= htmlspecialchars($c['nom_categorie']) ?>"></div>
    <div><label class="form-label">Remise (%)</label><input type="number" name="remise_defaut" class="form-control" step="0.01" min="0" max="100" value="<?= $c['remise_defaut']??0 ?>"></div>
    <div><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($c['description']??'') ?></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeCategories.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
