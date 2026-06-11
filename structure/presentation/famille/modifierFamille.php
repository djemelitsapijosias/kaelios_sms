<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Famille.php';
$titrePage='Modifier famille'; Auth::verifier();
if(!Auth::peutEcrire('STOCK')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$id=(int)Utils::get('id'); $f=(new Famille())->parId($id);
if(!$f){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('structure/presentation/famille/listeFamilles.php'); }
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Modifier famille</h1></div>
  <a href="listeFamilles.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:600px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/structure/traitement/famille/modifierFamille.php">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="form-grid form-grid-2">
    <div><label class="form-label">Code *</label><input type="text" name="code_famille" class="form-control" required value="<?= htmlspecialchars($f['code_famille']) ?>"></div>
    <div><label class="form-label">Nom *</label><input type="text" name="nom_famille" class="form-control" required value="<?= htmlspecialchars($f['nom_famille']) ?>"></div>
    <div style="grid-column:span 2"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($f['description']??'') ?></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeFamilles.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
