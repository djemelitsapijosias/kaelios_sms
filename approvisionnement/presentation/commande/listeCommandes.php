<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/CommandeAchat.php';
$titrePage = 'Commandes achat'; Auth::verifier();
$items = (new CommandeAchat())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Commandes fournisseurs</h1><p class="page-subtitle"><?= count($items) ?> commande(s)</p></div>
  <?php if(Auth::peutEcrire('APPRO')): ?>
  <a href="ajouterCommande.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvelle commande</a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>N° Commande</th><th>Fournisseur</th><th>Date</th><th>Livraison prévue</th><th>Total TTC</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-cart3"></i><p>Aucune commande</p></div></td></tr>
    <?php else: foreach($items as $c): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($c['numero_commande']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($c['nom_fournisseur']??'—') ?></td>
      <td><?= Utils::formaterDate(substr($c['date_commande'],0,10)) ?></td>
      <td class="td-muted"><?= Utils::formaterDate($c['date_livraison_prevue']??'') ?></td>
      <td class="fw-600"><?= Utils::formaterMontant((float)($c['montant_total']??0)) ?></td>
      <td><span class="badge badge-<?= Utils::statutBadge($c['statut']) ?>"><?= Utils::statutLabel($c['statut']) ?></span></td>
      <td class="td-actions">
        <a href="detailCommande.php?id=<?= $c['id_commande_achat'] ?>" class="btn btn-icon view"><i class="bi bi-eye"></i></a>
        <?php if(Auth::peutEcrire('APPRO') && $c['statut']==='brouillon'): ?>
        <a href="modifierCommande.php?id=<?= $c['id_commande_achat'] ?>" class="btn btn-icon edit"><i class="bi bi-pencil"></i></a>
        <?php endif; ?>
        <a href="imprimerCommande.php?id=<?= $c['id_commande_achat'] ?>" class="btn btn-icon pdf" target="_blank" title="PDF"><i class="bi bi-file-pdf"></i></a>
        <?php if(Auth::peutSupprimer('APPRO') && $c['statut']==='brouillon'): ?>
        <a href="<?= BASE_URL ?>/approvisionnement/traitement/commande/supprimerCommande.php?id=<?= $c['id_commande_achat'] ?>" class="btn btn-icon delete btn-supprimer"><i class="bi bi-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
