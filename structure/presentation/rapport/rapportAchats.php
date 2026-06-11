<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/CommandeAchat.php';
require_once BASE_PATH . '/approvisionnement/model/FactureFournisseur.php';
$titrePage = 'Rapport des achats'; Auth::verifier();
$dateDebut = Utils::get('date_debut', date('Y-m-01'));
$dateFin   = Utils::get('date_fin',   date('Y-m-d'));
$model     = new CommandeAchat();
$commandes = $model->parPeriode($dateDebut, $dateFin);
$factures  = (new FactureFournisseur())->parPeriode($dateDebut, $dateFin);
$totalCmd  = array_sum(array_column($commandes, 'montant_total'));
$totalFac  = array_sum(array_column($factures, 'montant_ttc'));
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Rapport des achats</h1></div>
  <a href="rapportAchats.php?export=1&date_debut=<?= urlencode($dateDebut) ?>&date_fin=<?= urlencode($dateFin) ?>" class="btn btn-secondary no-print"><i class="bi bi-file-pdf"></i> Exporter PDF</a>
</div>

<form method="GET" class="card no-print" style="margin-bottom:20px;">
  <div class="filter-bar">
    <div><label class="form-label" style="margin-bottom:4px;">Du</label><input type="date" name="date_debut" class="form-control" value="<?= htmlspecialchars($dateDebut) ?>"></div>
    <div><label class="form-label" style="margin-bottom:4px;">Au</label><input type="date" name="date_fin" class="form-control" value="<?= htmlspecialchars($dateFin) ?>"></div>
    <button type="submit" class="btn btn-primary" style="margin-top:20px;"><i class="bi bi-funnel"></i> Filtrer</button>
  </div>
</form>

<div class="stats-grid" style="grid-template-columns:repeat(3,1fr);margin-bottom:20px;">
  <div class="stat-card brand"><div class="stat-icon brand"><i class="bi bi-cart3"></i></div>
    <div><div class="stat-value"><?= count($commandes) ?></div><div class="stat-label">Commandes</div></div></div>
  <div class="stat-card info"><div class="stat-icon info"><i class="bi bi-file-earmark-text"></i></div>
    <div><div class="stat-value"><?= count($factures) ?></div><div class="stat-label">Factures</div></div></div>
  <div class="stat-card success"><div class="stat-icon success"><i class="bi bi-cash-stack"></i></div>
    <div><div class="stat-value" style="font-size:16px;"><?= Utils::formaterMontant($totalFac) ?></div><div class="stat-label">Total facturé</div></div></div>
</div>

<div class="card" style="margin-bottom:20px;">
  <div class="card-header"><span class="card-title"><i class="bi bi-cart3"></i> Commandes (<?= Utils::formaterDate($dateDebut) ?> → <?= Utils::formaterDate($dateFin) ?>)</span></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>N° Commande</th><th>Fournisseur</th><th>Date</th><th>Montant</th><th>Statut</th></tr></thead>
    <tbody>
    <?php if(empty($commandes)): ?><tr><td colspan="5"><div class="empty-state"><i class="bi bi-inbox"></i><p>Aucune commande sur cette période</p></div></td></tr>
    <?php else: foreach($commandes as $c): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($c['numero_commande']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($c['nom_fournisseur']??'—') ?></td>
      <td><?= Utils::formaterDate(substr($c['date_commande'],0,10)) ?></td>
      <td class="fw-600"><?= Utils::formaterMontant((float)($c['montant_total']??0)) ?></td>
      <td><span class="badge badge-<?= Utils::statutBadge($c['statut']) ?>"><?= Utils::statutLabel($c['statut']) ?></span></td>
    </tr>
    <?php endforeach; endif; ?>
    <?php if(!empty($commandes)): ?>
    <tr style="background:var(--gray-50);font-weight:600;">
      <td colspan="3" style="text-align:right;padding:10px 14px;">Total</td>
      <td style="padding:10px 14px;"><?= Utils::formaterMontant($totalCmd) ?></td><td></td>
    </tr>
    <?php endif; ?>
    </tbody>
  </table></div>
</div>

<div class="card">
  <div class="card-header"><span class="card-title"><i class="bi bi-file-earmark-text"></i> Factures fournisseurs</span></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>N° Facture</th><th>Fournisseur</th><th>Date</th><th>Montant TTC</th><th>Paiement</th></tr></thead>
    <tbody>
    <?php if(empty($factures)): ?><tr><td colspan="5"><div class="empty-state"><i class="bi bi-inbox"></i><p>Aucune facture</p></div></td></tr>
    <?php else: foreach($factures as $f): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($f['numero_facture']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($f['nom_fournisseur']) ?></td>
      <td><?= Utils::formaterDate(substr($f['date_facture'],0,10)) ?></td>
      <td class="fw-600"><?= Utils::formaterMontant((float)$f['montant_ttc']) ?></td>
      <td><span class="badge badge-<?= Utils::statutBadge($f['statut_paiement']??'impayée') ?>"><?= Utils::statutLabel($f['statut_paiement']??'impayée') ?></span></td>
    </tr>
    <?php endforeach; endif; ?>
    <?php if(!empty($factures)): ?>
    <tr style="background:var(--gray-50);font-weight:600;">
      <td colspan="3" style="text-align:right;padding:10px 14px;">Total TTC</td>
      <td style="padding:10px 14px;"><?= Utils::formaterMontant($totalFac) ?></td><td></td>
    </tr>
    <?php endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
