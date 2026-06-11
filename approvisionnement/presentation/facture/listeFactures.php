<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/FactureFournisseur.php';
$titrePage = 'Factures fournisseurs'; Auth::verifier();
$items = (new FactureFournisseur())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Factures fournisseurs</h1><p class="page-subtitle"><?= count($items) ?> facture(s)</p></div>
  <?php if(Auth::peutEcrire('APPRO')): ?>
  <a href="ajouterFacture.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouvelle facture</a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>N° Facture</th><th>Fournisseur</th><th>Date</th><th>Échéance</th><th>Montant TTC</th><th>Paiement</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-file-earmark-text"></i><p>Aucune facture</p></div></td></tr>
    <?php else: foreach($items as $f): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($f['numero_facture']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($f['nom_fournisseur']) ?></td>
      <td><?= Utils::formaterDate(substr($f['date_facture'],0,10)) ?></td>
      <td class="td-muted"><?= Utils::formaterDate($f['date_echeance']??'') ?></td>
      <td class="fw-600"><?= Utils::formaterMontant((float)$f['montant_ttc']) ?></td>
      <td><span class="badge badge-<?= Utils::statutBadge($f['statut_paiement']??'impayée') ?>"><?= Utils::statutLabel($f['statut_paiement']??'impayée') ?></span></td>
      <td class="td-actions">
        <a href="detailFacture.php?id=<?= $f['id_facture_fourn'] ?>" class="btn btn-icon view"><i class="bi bi-eye"></i></a>
        <?php if(Auth::peutEcrire('APPRO') && ($f['statut_paiement']??'impayée')!=='payée'): ?>
        <a href="payerFacture.php?id=<?= $f['id_facture_fourn'] ?>" class="btn btn-icon pay" title="Régler"><i class="bi bi-cash-coin"></i></a>
        <?php endif; ?>
        <a href="imprimerFacture.php?id=<?= $f['id_facture_fourn'] ?>" class="btn btn-icon pdf" target="_blank"><i class="bi bi-file-pdf"></i></a>
        <?php if(Auth::peutSupprimer('APPRO') && ($f['statut_paiement']??'impayée')==='impayée'): ?>
        <a href="<?= BASE_URL ?>/approvisionnement/traitement/facture/supprimerFacture.php?id=<?= $f['id_facture_fourn'] ?>" class="btn btn-icon delete btn-supprimer"><i class="bi bi-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
