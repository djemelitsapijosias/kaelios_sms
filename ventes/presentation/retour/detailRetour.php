<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Retour.php';
Auth::verifier();
$id=(int)Utils::get('id'); $m=new Retour();
$r=$m->parId($id); $lignes=$m->lignes($id);
if(!$r){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('ventes/presentation/retour/listeRetours.php'); }
$titrePage='Retour '.$r['numero_retour'];
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Retour <?= htmlspecialchars($r['numero_retour']??'') ?></h1>
    <span class="badge badge-<?= Utils::statutBadge($r['statut']??'en_attente') ?>"><?= Utils::statutLabel($r['statut']??'en_attente') ?></span></div>
  <div class="page-actions">
    <?php if(Auth::peutEcrire('VENTE') && ($r['statut']??'en_attente')==='en_attente'): ?>
    <a href="<?= BASE_URL ?>/ventes/traitement/retour/validerRetour.php?id=<?= $id ?>" class="btn btn-success"><i class="bi bi-check-circle"></i> Valider</a>
    <?php endif; ?>
    <a href="listeRetours.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
  </div>
</div>
<div class="card" style="max-width:700px;margin-bottom:20px;"><div class="card-body"><div class="detail-grid">
  <div class="detail-field"><label>N° Retour</label><span class="td-mono"><?= htmlspecialchars($r['numero_retour']??'—') ?></span></div>
  <div class="detail-field"><label>Commande</label><span class="td-mono"><?= htmlspecialchars($r['numero_commande']??'—') ?></span></div>
  <div class="detail-field"><label>Client</label><span><?= htmlspecialchars($r['nom_client']??'—') ?></span></div>
  <div class="detail-field"><label>Dépôt</label><span><?= htmlspecialchars($r['nom_depot']??'—') ?></span></div>
  <div class="detail-field"><label>Date</label><span><?= Utils::formaterDate(substr($r['date_retour'],0,10)) ?></span></div>
  <div class="detail-field"><label>Motif</label><span><?= htmlspecialchars($r['motif']??'—') ?></span></div>
</div></div></div>
<div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-list-ul"></i> Produits retournés</span></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Produit</th><th>Quantité</th></tr></thead>
    <tbody>
    <?php foreach($lignes as $l): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($l['code_produit']??'—') ?></td>
      <td class="fw-600"><?= htmlspecialchars($l['nom_produit']??'—') ?></td>
      <td><?= $l['quantite'] ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
