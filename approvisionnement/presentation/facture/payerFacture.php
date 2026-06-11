<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/FactureFournisseur.php';
$titrePage = 'Régler facture'; Auth::verifier();
if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$id=(int)Utils::get('id');
$f=(new FactureFournisseur())->parId($id);
if(!$f){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('approvisionnement/presentation/facture/listeFactures.php'); }
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Régler la facture</h1><p class="page-subtitle"><?= htmlspecialchars($f['numero_facture']) ?></p></div>
  <a href="listeFactures.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;max-width:900px;">
  <div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-info-circle"></i> Facture</span></div>
    <div class="card-body"><div class="detail-grid">
      <div class="detail-field"><label>N° Facture</label><span class="td-mono"><?= htmlspecialchars($f['numero_facture']) ?></span></div>
      <div class="detail-field"><label>Fournisseur</label><span><?= htmlspecialchars($f['nom_fournisseur']) ?></span></div>
      <div class="detail-field"><label>Montant TTC</label><span class="fw-700 text-brand"><?= Utils::formaterMontant((float)$f['montant_ttc']) ?></span></div>
      <div class="detail-field"><label>Déjà payé</label><span class="text-success fw-600"><?= Utils::formaterMontant((float)($f['montant_paye']??0)) ?></span></div>
      <div class="detail-field"><label>Restant dû</label><span class="text-danger fw-700"><?= Utils::formaterMontant((float)$f['montant_ttc'] - (float)($f['montant_paye']??0)) ?></span></div>
    </div></div>
  </div>
  <div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-cash-coin"></i> Enregistrer paiement</span></div>
    <div class="card-body">
    <form method="POST" action="<?= BASE_URL ?>/approvisionnement/traitement/facture/payerFacture.php">
      <input type="hidden" name="id_facture_fourn" value="<?= $id ?>">
      <div style="margin-bottom:14px;"><label class="form-label">Montant *</label>
        <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
          <input type="number" name="montant" class="form-control" step="1" min="1" value="<?= (float)$f['montant_ttc'] - (float)($f['montant_paye']??0) ?>" required></div></div>
      <div style="margin-bottom:14px;"><label class="form-label">Mode paiement *</label>
        <select name="mode_paiement" class="form-select" required>
          <option value="espèces">Espèces</option>
          <option value="chèque">Chèque</option>
          <option value="virement">Virement bancaire</option>
          <option value="mobile_money">Mobile Money</option>
        </select></div>
      <div style="margin-bottom:14px;"><label class="form-label">Référence</label><input type="text" name="reference" class="form-control" placeholder="N° chèque, réf virement..."></div>
      <div style="margin-bottom:14px;"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
      <button type="submit" class="btn btn-success" style="width:100%;"><i class="bi bi-check-circle"></i> Enregistrer le paiement</button>
    </form>
    </div>
  </div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
