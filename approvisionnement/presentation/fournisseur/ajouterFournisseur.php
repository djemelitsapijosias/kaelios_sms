<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/Fournisseur.php';
$titrePage = 'Nouveau fournisseur'; Auth::verifier();
if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouveau fournisseur</h1></div>
  <a href="listeFournisseurs.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:820px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/approvisionnement/traitement/fournisseur/ajouterFournisseur.php">
  <div class="form-grid form-grid-2">
    <div><label class="form-label">Code *</label><input type="text" name="code_fournisseur" class="form-control" required placeholder="FOUR-001"></div>
    <div><label class="form-label">Nom *</label><input type="text" name="nom_fournisseur" class="form-control" required placeholder="Raison sociale"></div>
    <div><label class="form-label">Téléphone</label><input type="text" name="telephone" class="form-control"></div>
    <div><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
    <div><label class="form-label">Contact</label><input type="text" name="contact" class="form-control"></div>
    <div><label class="form-label">Conditions paiement</label><input type="text" name="conditions_paiement" class="form-control" placeholder="30 jours net"></div>
    <div style="grid-column:span 2"><label class="form-label">Adresse</label><textarea name="adresse" class="form-control" rows="2"></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeFournisseurs.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form>
</div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
