<?php

define('BASE_PATH', __DIR__);
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';
require_once BASE_PATH . '/structure/model/Stock.php';
require_once BASE_PATH . '/approvisionnement/model/CommandeAchat.php';
require_once BASE_PATH . '/ventes/model/CommandeVente.php';
require_once BASE_PATH . '/ventes/model/FactureClient.php';

$titrePage = 'Tableau de bord';
Auth::verifier();

$stockModel = new Stock();
$stats = $stockModel->statistiques();
$stockCritique = $stockModel->stockCritique();

$facModel = new FactureClient();
$impayees = $facModel->impayees();

include BASE_PATH . '/common/Header.php';
include BASE_PATH . '/common/Menu.php';
?>

<div class="page-header">
  <div>
    <h1 class="page-title">Tableau de bord</h1>
    <p class="page-subtitle">Vue d'ensemble de votre activité</p>
  </div>
  <div class="page-actions">
    <span class="topbar-date"><i class="bi bi-calendar3"></i> <?= date('l d F Y') ?></span>
  </div>
</div>

<!-- Stats Stock -->
<div class="stats-grid">
  <div class="stat-card brand">
    <div class="stat-icon brand"><i class="bi bi-box-seam"></i></div>
    <div>
      <div class="stat-value"><?= number_format($stats['total_produits'] ?? 0) ?></div>
      <div class="stat-label">Produits en stock</div>
    </div>
  </div>
  <div class="stat-card info">
    <div class="stat-icon info"><i class="bi bi-layers"></i></div>
    <div>
      <div class="stat-value"><?= number_format($stats['total_unites'] ?? 0) ?></div>
      <div class="stat-label">Unités totales</div>
    </div>
  </div>
  <div class="stat-card success">
    <div class="stat-icon success"><i class="bi bi-check-circle"></i></div>
    <div>
      <div class="stat-value"><?= $stats['normaux'] ?? 0 ?></div>
      <div class="stat-label">Niveaux normaux</div>
    </div>
  </div>
  <div class="stat-card warning">
    <div class="stat-icon warning"><i class="bi bi-exclamation-triangle"></i></div>
    <div>
      <div class="stat-value"><?= ($stats['faibles'] ?? 0) + ($stats['critiques'] ?? 0) ?></div>
      <div class="stat-label">Niveaux faibles/critiques</div>
    </div>
  </div>
  <div class="stat-card danger">
    <div class="stat-icon danger"><i class="bi bi-x-circle"></i></div>
    <div>
      <div class="stat-value"><?= $stats['ruptures'] ?? 0 ?></div>
      <div class="stat-label">Ruptures de stock</div>
    </div>
  </div>
  <div class="stat-card danger">
    <div class="stat-icon danger"><i class="bi bi-file-earmark-x"></i></div>
    <div>
      <div class="stat-value"><?= count($impayees) ?></div>
      <div class="stat-label">Factures impayées</div>
    </div>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

  <!-- Stock critique -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-exclamation-triangle-fill" style="color:#ef4444;"></i> Alertes stock</span>
      <a href="<?= BASE_URL ?>/structure/presentation/stock/listeStock.php" class="btn btn-sm btn-secondary">Voir tout</a>
    </div>
    <?php if (empty($stockCritique)): ?>
    <div class="empty-state" style="padding:32px;">
      <i class="bi bi-check-circle" style="color:#10b981;opacity:1;font-size:28px;"></i>
      <p style="margin-top:8px;color:var(--success-text);font-weight:500;">Tous les stocks sont à niveau normal</p>
    </div>
    <?php else: ?>
    <div class="table-container">
      <table class="data-table">
        <thead><tr><th>Produit</th><th>Dépôt</th><th>Qté</th><th>État</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($stockCritique, 0, 8) as $s): ?>
        <tr>
          <td class="fw-600"><?= htmlspecialchars($s['nom_produit']) ?></td>
          <td class="td-muted"><?= htmlspecialchars($s['nom_depot']) ?></td>
          <td class="fw-600"><?= $s['quantite'] ?></td>
          <td><span class="badge badge-<?= Utils::statutBadge($s['etat_stock']) ?>"><?= Utils::statutLabel($s['etat_stock']) ?></span></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

  <!-- Factures impayées -->
  <div class="card">
    <div class="card-header">
      <span class="card-title"><i class="bi bi-clock-history" style="color:#f59e0b;"></i> Factures impayées</span>
      <a href="<?= BASE_URL ?>/ventes/presentation/facture/listeFactures.php" class="btn btn-sm btn-secondary">Voir tout</a>
    </div>
    <?php if (empty($impayees)): ?>
    <div class="empty-state" style="padding:32px;">
      <i class="bi bi-check-circle" style="color:#10b981;opacity:1;font-size:28px;"></i>
      <p style="margin-top:8px;color:var(--success-text);font-weight:500;">Aucune facture impayée</p>
    </div>
    <?php else: ?>
    <div class="table-container">
      <table class="data-table">
        <thead><tr><th>N° Facture</th><th>Client</th><th>Montant</th><th>Échéance</th></tr></thead>
        <tbody>
        <?php foreach (array_slice($impayees, 0, 8) as $f): ?>
        <tr>
          <td class="td-mono"><?= htmlspecialchars($f['numero_facture']) ?></td>
          <td><?= htmlspecialchars($f['nom_client']) ?></td>
          <td class="fw-600"><?= Utils::formaterMontant((float)$f['montant_ttc']) ?></td>
          <td class="td-muted"><?= Utils::formaterDate($f['date_echeance'] ?? '') ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>

</div>

<?php include BASE_PATH . '/common/Footer.php'; ?>
