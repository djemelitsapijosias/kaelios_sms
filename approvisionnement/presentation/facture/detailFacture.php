<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/FactureFournisseur.php';
require_once BASE_PATH . '/approvisionnement/model/PaiementFournisseur.php';
Auth::verifier();
$id=(int)Utils::get('id'); $m=new FactureFournisseur();
$f=$m->parId($id);
if(!$f){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('approvisionnement/presentation/facture/listeFactures.php'); }
$paiements=(new PaiementFournisseur())->parFacture($id);
$titrePage='Facture fournisseur';
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title"><?= htmlspecialchars($f['numero_facture']) ?></h1>
    <span class="badge badge-<?= Utils::statutBadge($f['statut_paiement']??'impayée') ?>"><?= Utils::statutLabel($f['statut_paiement']??'impayée') ?></span>
  </div>
  <div class="page-actions">
    <a href="imprimerFacture.php?id=<?= $id ?>" class="btn btn-secondary" target="_blank"><i class="bi bi-file-pdf"></i> PDF</a>
    <?php if(($f['statut_paiement']??'impayée')!=='payée' && Auth::peutEcrire('APPRO')): ?>
    <a href="payerFacture.php?id=<?= $id ?>" class="btn btn-success"><i class="bi bi-cash-coin"></i> Régler</a>
    <?php endif; ?>
    <a href="listeFactures.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
  </div>
</div>
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px;">
  <div class="card"><div class="card-body"><div class="detail-grid">
    <div class="detail-field"><label>Fournisseur</label><span><?= htmlspecialchars($f['nom_fournisseur']) ?></span></div>
    <div class="detail-field"><label>Date facture</label><span><?= Utils::formaterDate(substr($f['date_facture'],0,10)) ?></span></div>
    <div class="detail-field"><label>Échéance</label><span><?= Utils::formaterDate($f['date_echeance']??'') ?></span></div>
    <div class="detail-field"><label>Montant HT</label><span><?= Utils::formaterMontant((float)$f['montant_ht']) ?></span></div>
    <div class="detail-field"><label>TVA</label><span><?= Utils::formaterMontant((float)$f['montant_tva']) ?></span></div>
    <div class="detail-field"><label>Montant TTC</label><span class="fw-700 text-brand"><?= Utils::formaterMontant((float)$f['montant_ttc']) ?></span></div>
    <div class="detail-field"><label>Payé</label><span class="text-success fw-600"><?= Utils::formaterMontant((float)($f['montant_paye']??0)) ?></span></div>
    <div class="detail-field"><label>Restant</label><span class="text-danger fw-700"><?= Utils::formaterMontant(max(0,(float)$f['montant_ttc']-(float)($f['montant_paye']??0))) ?></span></div>
  </div></div></div>
</div>
<?php if(!empty($paiements)): ?>
<div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-cash-stack"></i> Historique des paiements</span></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Date</th><th>Montant</th><th>Mode</th><th>Référence</th><th>Agent</th></tr></thead>
    <tbody>
    <?php foreach($paiements as $p): ?>
    <tr>
      <td><?= Utils::formaterDate(substr($p['date_paiement'],0,10)) ?></td>
      <td class="fw-600"><?= Utils::formaterMontant((float)$p['montant']) ?></td>
      <td><?= htmlspecialchars($p['mode_paiement']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($p['reference']??'—') ?></td>
      <td><?= htmlspecialchars($p['prenom_agent'].' '.$p['nom_agent']) ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php endif; ?>
<?php include BASE_PATH . '/common/Footer.php'; ?>
