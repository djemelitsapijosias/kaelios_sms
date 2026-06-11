<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Produit.php';
$titrePage='Produits'; Auth::verifier();
$items=(new Produit())->tous();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Catalogue produits</h1><p class="page-subtitle"><?= count($items) ?> produit(s)</p></div>
  <?php if(Auth::peutEcrire('STOCK')): ?>
  <a href="ajouterProduit.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau produit</a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher un produit..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Nom</th><th>Famille</th><th>Unité</th><th>Prix achat</th><th>Prix vente</th><th>TVA</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="9"><div class="empty-state"><i class="bi bi-box"></i><p>Aucun produit</p></div></td></tr>
    <?php else: foreach($items as $p): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($p['code_produit']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($p['nom_produit']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($p['nom_famille']??'—') ?></td>
      <td><?= htmlspecialchars($p['unite_mesure']) ?></td>
      <td><?= Utils::formaterMontant((float)$p['prix_achat']) ?></td>
      <td class="fw-600"><?= Utils::formaterMontant((float)$p['prix_vente']) ?></td>
      <td><?= $p['tva'] ?>%</td>
      <td><span class="badge <?= $p['actif']?'badge-success':'badge-draft' ?>"><?= $p['actif']?'Actif':'Inactif' ?></span></td>
      <td class="td-actions">
        <a href="detailProduit.php?id=<?= $p['id_produit'] ?>" class="btn btn-icon view"><i class="bi bi-eye"></i></a>
        <?php if(Auth::peutEcrire('STOCK')): ?>
        <a href="modifierProduit.php?id=<?= $p['id_produit'] ?>" class="btn btn-icon edit"><i class="bi bi-pencil"></i></a>
        <?php endif; ?>
        <?php if(Auth::peutSupprimer('STOCK')): ?>
        <a href="<?= BASE_URL ?>/structure/traitement/produit/supprimerProduit.php?id=<?= $p['id_produit'] ?>" class="btn btn-icon delete btn-supprimer"><i class="bi bi-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
