<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Client.php';
Auth::verifier();
$id=(int)Utils::get('id'); $c=(new Client())->parId($id);
if(!$c){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('ventes/presentation/client/listeClients.php'); }
$titrePage='Client'; include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title"><?= htmlspecialchars($c['nom_client']) ?></h1>
    <span class="badge <?= $c['actif']?'badge-success':'badge-draft' ?>"><?= $c['actif']?'Actif':'Inactif' ?></span></div>
  <div class="page-actions">
    <?php if(Auth::peutEcrire('VENTE')): ?>
    <a href="modifierClient.php?id=<?= $id ?>" class="btn btn-secondary"><i class="bi bi-pencil"></i> Modifier</a>
    <?php endif; ?>
    <a href="listeClients.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
  </div>
</div>
<div class="card" style="max-width:700px;"><div class="card-body"><div class="detail-grid">
  <div class="detail-field"><label>Code</label><span class="td-mono"><?= htmlspecialchars($c['code_client']) ?></span></div>
  <div class="detail-field"><label>Nom</label><span><?= htmlspecialchars($c['nom_client']) ?></span></div>
  <div class="detail-field"><label>Téléphone</label><span><?= htmlspecialchars($c['telephone']??'—') ?></span></div>
  <div class="detail-field"><label>Email</label><span><?= htmlspecialchars($c['email']??'—') ?></span></div>
  <div class="detail-field"><label>Contact</label><span><?= htmlspecialchars($c['contact']??'—') ?></span></div>
  <div class="detail-field"><label>Catégorie</label><span><?= htmlspecialchars($c['nom_categorie']??'—') ?></span></div>
  <div class="detail-field"><label>Limite crédit</label><span><?= Utils::formaterMontant((float)($c['limite_credit']??0)) ?></span></div>
  <div class="detail-field" style="grid-column:span 2"><label>Adresse</label><span><?= nl2br(htmlspecialchars($c['adresse']??'—')) ?></span></div>
</div></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
