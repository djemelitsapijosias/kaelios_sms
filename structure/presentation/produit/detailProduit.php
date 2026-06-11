<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Produit.php';
require_once BASE_PATH . '/structure/model/Stock.php';
Auth::verifier();
$id=(int)Utils::get('id'); $p=(new Produit())->parId($id);
if(!$p){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('structure/presentation/produit/listeProduits.php'); }
$stocks=(new Stock())->parProduit($id);
$titrePage='Produit'; include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title"><?= htmlspecialchars($p['nom_produit']) ?></h1>
    <span class="badge <?= $p['actif']?'badge-success':'badge-draft' ?>"><?= $p['actif']?'Actif':'Inactif' ?></span></div>
  <div class="page-actions">
    <?php if(Auth::peutEcrire('STOCK')): ?>
    <a href="modifierProduit.php?id=<?= $id ?>" class="btn btn-secondary"><i class="bi bi-pencil"></i> Modifier</a>
    <?php endif; ?>
    <a href="listeProduits.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
  </div>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
  <div class="card"><div class="card-body"><div class="detail-grid">
    <div class="detail-field"><label>Code</label><span class="td-mono"><?= htmlspecialchars($p['code_produit']) ?></span></div>
    <div class="detail-field"><label>Désignation</label><span><?= htmlspecialchars($p['nom_produit']) ?></span></div>
    <div class="detail-field"><label>Famille</label><span><?= htmlspecialchars($p['nom_famille']??'—') ?></span></div>
    <div class="detail-field"><label>Unité</label><span><?= htmlspecialchars($p['unite_mesure']) ?></span></div>
    <div class="detail-field"><label>Prix achat</label><span><?= Utils::formaterMontant((float)$p['prix_achat']) ?></span></div>
    <div class="detail-field"><label>Prix vente</label><span class="fw-700 text-brand"><?= Utils::formaterMontant((float)$p['prix_vente']) ?></span></div>
    <div class="detail-field"><label>TVA</label><span><?= $p['tva'] ?>%</span></div>
    <div class="detail-field"><label>Stock min.</label><span><?= $p['stock_min']??0 ?></span></div>
  </div></div></div>
  <div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-archive"></i> Stock par dépôt</span></div>
    <div class="table-container"><table class="data-table">
      <thead><tr><th>Dépôt</th><th>Quantité</th><th>État</th></tr></thead>
      <tbody>
      <?php if(empty($stocks)): ?>
      <tr><td colspan="3"><div class="empty-state" style="padding:20px;"><p>Aucun stock enregistré</p></div></td></tr>
      <?php else: foreach($stocks as $s): ?>
      <tr>
        <td><?= htmlspecialchars($s['nom_depot']) ?></td>
        <td class="fw-600"><?= $s['quantite'] ?> <?= htmlspecialchars($p['unite_mesure']) ?></td>
        <td><span class="badge badge-<?= Utils::statutBadge($s['etat_stock']??'normal') ?>"><?= Utils::statutLabel($s['etat_stock']??'normal') ?></span></td>
      </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table></div>
  </div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
