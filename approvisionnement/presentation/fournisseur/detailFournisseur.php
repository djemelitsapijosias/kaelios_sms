<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/Fournisseur.php';
Auth::verifier();
$id = (int)Utils::get('id');
$f = (new Fournisseur())->parId($id);
if(!$f){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('approvisionnement/presentation/fournisseur/listeFournisseurs.php'); }
$titrePage = 'Fournisseur'; include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title"><?= htmlspecialchars($f['nom_fournisseur']) ?></h1>
    <span class="badge <?= $f['actif']?'badge-success':'badge-draft' ?>"><?= $f['actif']?'Actif':'Inactif' ?></span></div>
  <div class="page-actions">
    <?php if(Auth::peutEcrire('APPRO')): ?>
    <a href="modifierFournisseur.php?id=<?= $id ?>" class="btn btn-secondary"><i class="bi bi-pencil"></i> Modifier</a>
    <?php endif; ?>
    <a href="listeFournisseurs.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
  </div>
</div>
<div class="card" style="max-width:700px;"><div class="card-body">
  <div class="detail-grid">
    <div class="detail-field"><label>Code</label><span class="td-mono"><?= htmlspecialchars($f['code_fournisseur']) ?></span></div>
    <div class="detail-field"><label>Nom</label><span><?= htmlspecialchars($f['nom_fournisseur']) ?></span></div>
    <div class="detail-field"><label>Téléphone</label><span><?= htmlspecialchars($f['telephone']??'—') ?></span></div>
    <div class="detail-field"><label>Email</label><span><?= htmlspecialchars($f['email']??'—') ?></span></div>
    <div class="detail-field"><label>Contact</label><span><?= htmlspecialchars($f['contact']??'—') ?></span></div>
    <div class="detail-field"><label>Conditions</label><span><?= htmlspecialchars($f['conditions_paiement']??'—') ?></span></div>
    <div class="detail-field" style="grid-column:span 2"><label>Adresse</label><span><?= nl2br(htmlspecialchars($f['adresse']??'—')) ?></span></div>
    <div class="detail-field"><label>Créé le</label><span><?= Utils::formaterDate(substr($f['date_creation']??'',0,10)) ?></span></div>
  </div>
</div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
