<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Livraison.php';
Auth::verifier();
$id=(int)Utils::get('id'); $m=new Livraison();
$l=$m->parId($id); $lignes=$m->lignes($id);
if(!$l){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('ventes/presentation/livraison/listeLivraisons.php'); }
$titrePage='Livraison';
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Livraison <?= htmlspecialchars($l['numero_livraison']??'') ?></h1></div>
  <div class="page-actions">
    <a href="imprimerLivraison.php?id=<?= $id ?>" class="btn btn-secondary" target="_blank"><i class="bi bi-file-pdf"></i> PDF</a>
    <a href="listeLivraisons.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
  </div>
</div>
<div class="card" style="max-width:700px;margin-bottom:20px;"><div class="card-body"><div class="detail-grid">
  <div class="detail-field"><label>Commande</label><span class="td-mono"><?= htmlspecialchars($l['numero_commande']) ?></span></div>
  <div class="detail-field"><label>Client</label><span><?= htmlspecialchars($l['nom_client']) ?></span></div>
  <div class="detail-field"><label>Dépôt</label><span><?= htmlspecialchars($l['nom_depot']) ?></span></div>
  <div class="detail-field"><label>Date</label><span><?= Utils::formaterDate(substr($l['date_livraison'],0,10)) ?></span></div>
</div></div></div>
<div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-list-ul"></i> Produits livrés</span></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Produit</th><th>Qté livrée</th><th>Unité</th></tr></thead>
    <tbody>
    <?php foreach($lignes as $ligne): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($ligne['code_produit']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($ligne['nom_produit']) ?></td>
      <td class="fw-600"><?= $ligne['quantite_livree'] ?></td>
      <td><?= htmlspecialchars($ligne['unite_mesure']) ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
