<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/Fournisseur.php';
$titrePage = 'Modifier fournisseur'; Auth::verifier();
if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$id = (int)Utils::get('id');
$f = (new Fournisseur())->parId($id);
if(!$f){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('approvisionnement/presentation/fournisseur/listeFournisseurs.php'); }
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Modifier fournisseur</h1><p class="page-subtitle"><?= htmlspecialchars($f['nom_fournisseur']) ?></p></div>
  <a href="listeFournisseurs.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:820px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/approvisionnement/traitement/fournisseur/modifierFournisseur.php">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="form-grid form-grid-2">
    <div><label class="form-label">Code *</label><input type="text" name="code_fournisseur" class="form-control" required value="<?= htmlspecialchars($f['code_fournisseur']) ?>"></div>
    <div><label class="form-label">Nom *</label><input type="text" name="nom_fournisseur" class="form-control" required value="<?= htmlspecialchars($f['nom_fournisseur']) ?>"></div>
    <div><label class="form-label">Téléphone</label><input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($f['telephone']??'') ?>"></div>
    <div><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($f['email']??'') ?>"></div>
    <div><label class="form-label">Contact</label><input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($f['contact']??'') ?>"></div>
    <div><label class="form-label">Conditions</label><input type="text" name="conditions_paiement" class="form-control" value="<?= htmlspecialchars($f['conditions_paiement']??'') ?>"></div>
    <div style="grid-column:span 2"><label class="form-label">Adresse</label><textarea name="adresse" class="form-control" rows="2"><?= htmlspecialchars($f['adresse']??'') ?></textarea></div>
    <div><label class="form-label">Statut</label>
      <select name="actif" class="form-select">
        <option value="1" <?= $f['actif']?'selected':'' ?>>Actif</option>
        <option value="0" <?= !$f['actif']?'selected':'' ?>>Inactif</option>
      </select>
    </div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeFournisseurs.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form>
</div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
