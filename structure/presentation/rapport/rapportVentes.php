<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/CommandeVente.php';
require_once BASE_PATH . '/ventes/model/FactureClient.php';
require_once BASE_PATH . '/ventes/model/Paiement.php';
$titrePage = 'Rapport des ventes'; Auth::verifier();
$dateDebut = Utils::get('date_debut', date('Y-m-01'));
$dateFin   = Utils::get('date_fin',   date('Y-m-d'));
$commandes = (new CommandeVente())->parPeriode($dateDebut, $dateFin);
$factures  = (new FactureClient())->parPeriode($dateDebut, $dateFin);
$paiements = (new Paiement())->parPeriode($dateDebut, $dateFin);
$totalCA   = array_sum(array_column($factures, 'montant_ttc'));
$totalEnc  = array_sum(array_column($paiements, 'montant'));
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Rapport des ventes</h1></div>
</div>
<form method="GET" class="card" style="margin-bottom:20px;">
  <div class="filter-bar">
    <div><label class="form-label" style="margin-bottom:4px;">Du</label><input type="date" name="date_debut" class="form-control" value="<?= htmlspecialchars($dateDebut) ?>"></div>
    <div><label class="form-label" style="margin-bottom:4px;">Au</label><input type="date" name="date_fin" class="form-control" value="<?= htmlspecialchars($dateFin) ?>"></div>
    <button type="submit" class="btn btn-primary" style="margin-top:20px;"><i class="bi bi-funnel"></i> Filtrer</button>
  </div>
</form>
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px;">
  <div class="stat-card brand"><div class="stat-icon brand"><i class="bi bi-receipt"></i></div>
    <div><div class="stat-value"><?= count($commandes) ?></div><div class="stat-label">Commandes</div></div></div>
  <div class="stat-card info"><div class="stat-icon info"><i class="bi bi-file-earmark-check"></i></div>
    <div><div class="stat-value"><?= count($factures) ?></div><div class="stat-label">Factures</div></div></div>
  <div class="stat-card success"><div class="stat-icon success"><i class="bi bi-graph-up-arrow"></i></div>
    <div><div class="stat-value" style="font-size:15px;"><?= Utils::formaterMontant($totalCA) ?></div><div class="stat-label">Chiffre d'affaires</div></div></div>
  <div class="stat-card warning"><div class="stat-icon warning"><i class="bi bi-cash-coin"></i></div>
    <div><div class="stat-value" style="font-size:15px;"><?= Utils::formaterMontant($totalEnc) ?></div><div class="stat-label">Encaissé</div></div></div>
</div>
<div class="card" style="margin-bottom:20px;">
  <div class="card-header"><span class="card-title"><i class="bi bi-file-earmark-check"></i> Factures clients</span></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>N° Facture</th><th>Client</th><th>Date</th><th>Montant TTC</th><th>Statut</th></tr></thead>
    <tbody>
    <?php if(empty($factures)): ?><tr><td colspan="5"><div class="empty-state"><i class="bi bi-inbox"></i><p>Aucune facture</p></div></td></tr>
    <?php else: foreach($factures as $f): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($f['numero_facture']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($f['nom_client']) ?></td>
      <td><?= Utils::formaterDate(substr($f['date_facture'],0,10)) ?></td>
      <td class="fw-600"><?= Utils::formaterMontant((float)$f['montant_ttc']) ?></td>
      <td><span class="badge badge-<?= Utils::statutBadge($f['statut_paiement']??'impayée') ?>"><?= Utils::statutLabel($f['statut_paiement']??'impayée') ?></span></td>
    </tr>
    <?php endforeach; endif; ?>
    <?php if(!empty($factures)): ?>
    <tr style="background:var(--gray-50);font-weight:600;">
      <td colspan="3" style="text-align:right;padding:10px 14px;">Total CA</td>
      <td style="padding:10px 14px;"><?= Utils::formaterMontant($totalCA) ?></td><td></td>
    </tr>
    <?php endif; ?>
    </tbody>
  </table></div>
</div>
<div class="card">
  <div class="card-header"><span class="card-title"><i class="bi bi-cash-stack"></i> Encaissements</span></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Date</th><th>Client</th><th>Montant</th><th>Mode</th></tr></thead>
    <tbody>
    <?php if(empty($paiements)): ?><tr><td colspan="4"><div class="empty-state"><i class="bi bi-inbox"></i><p>Aucun encaissement</p></div></td></tr>
    <?php else: foreach($paiements as $p): ?>
    <tr>
      <td><?= Utils::formaterDate(substr($p['date_paiement'],0,10)) ?></td>
      <td class="fw-600"><?= htmlspecialchars($p['nom_client']) ?></td>
      <td class="fw-600 text-success"><?= Utils::formaterMontant((float)$p['montant']) ?></td>
      <td><?= htmlspecialchars($p['mode_paiement']) ?></td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
