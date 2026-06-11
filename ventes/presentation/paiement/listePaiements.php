<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Paiement.php';
$titrePage='Paiements clients'; Auth::verifier();
$items=(new Paiement())->tous();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Paiements clients</h1><p class="page-subtitle"><?= count($items) ?> paiement(s)</p></div>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Date</th><th>N° Facture</th><th>Client</th><th>Montant</th><th>Mode</th><th>Référence</th><th>Agent</th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-cash-coin"></i><p>Aucun paiement</p></div></td></tr>
    <?php else: foreach($items as $p): ?>
    <tr>
      <td><?= Utils::formaterDate(substr($p['date_paiement'],0,10)) ?></td>
      <td class="td-mono"><?= htmlspecialchars($p['numero_facture']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($p['nom_client']) ?></td>
      <td class="fw-600 text-success"><?= Utils::formaterMontant((float)$p['montant']) ?></td>
      <td><?= htmlspecialchars($p['mode_paiement']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($p['reference']??'—') ?></td>
      <td><?= htmlspecialchars($p['prenom_agent'].' '.$p['nom_agent']) ?></td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
