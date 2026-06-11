<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/Reception.php';
Auth::verifier();
$id=(int)Utils::get('id'); $m=new Reception();
$r=$m->parId($id);
if(!$r){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('approvisionnement/presentation/reception/listeReceptions.php'); }
$lignes=$m->lignes($id);
$titrePage='Réception';
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Réception <?= htmlspecialchars($r['numero_reception']??'') ?></h1></div>
  <div class="page-actions">
    <a href="imprimerReception.php?id=<?= $id ?>" class="btn btn-secondary" target="_blank"><i class="bi bi-file-pdf"></i> PDF</a>
    <a href="listeReceptions.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
  </div>
</div>
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px;">
  <div class="card"><div class="card-body"><div class="detail-grid">
    <div class="detail-field"><label>Commande</label><span class="td-mono"><?= htmlspecialchars($r['numero_commande']) ?></span></div>
    <div class="detail-field"><label>Fournisseur</label><span><?= htmlspecialchars($r['nom_fournisseur']) ?></span></div>
    <div class="detail-field"><label>Dépôt</label><span><?= htmlspecialchars($r['nom_depot']) ?></span></div>
    <div class="detail-field"><label>Date</label><span><?= Utils::formaterDate(substr($r['date_reception'],0,10)) ?></span></div>
    <?php if($r['notes']): ?><div class="detail-field" style="grid-column:span 2"><label>Notes</label><span><?= nl2br(htmlspecialchars($r['notes'])) ?></span></div><?php endif; ?>
  </div></div></div>
</div>
<div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-list-ul"></i> Produits reçus</span></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Produit</th><th>Qté reçue</th><th>Unité</th></tr></thead>
    <tbody>
    <?php foreach($lignes as $l): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($l['code_produit']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($l['nom_produit']) ?></td>
      <td class="fw-600"><?= $l['quantite_recue'] ?></td>
      <td><?= htmlspecialchars($l['unite_mesure']) ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
