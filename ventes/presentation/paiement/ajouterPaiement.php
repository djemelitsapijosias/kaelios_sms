<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/FactureClient.php';
require_once BASE_PATH . '/ventes/model/Paiement.php';
$titrePage='Encaisser paiement'; Auth::verifier();
if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$idFac=(int)Utils::get('id_facture');
$f=(new FactureClient())->parId($idFac);
if(!$f){ Session::flashSet('erreur','Facture introuvable.'); Utils::rediriger('ventes/presentation/facture/listeFactures.php'); }
$totalPaye=(new FactureClient())->totalPaye($idFac);
$restant=max(0,(float)$f['montant_ttc']-$totalPaye);
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Encaisser un paiement</h1><p class="page-subtitle"><?= htmlspecialchars($f['numero_facture']) ?></p></div>
  <a href="<?= BASE_URL ?>/ventes/presentation/facture/listeFactures.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;max-width:900px;">
  <div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-file-earmark-check"></i> Facture</span></div>
    <div class="card-body"><div class="detail-grid">
      <div class="detail-field"><label>N° Facture</label><span class="td-mono"><?= htmlspecialchars($f['numero_facture']) ?></span></div>
      <div class="detail-field"><label>Client</label><span><?= htmlspecialchars($f['nom_client']) ?></span></div>
      <div class="detail-field"><label>Total TTC</label><span class="fw-700 text-brand"><?= Utils::formaterMontant((float)$f['montant_ttc']) ?></span></div>
      <div class="detail-field"><label>Déjà encaissé</label><span class="text-success fw-600"><?= Utils::formaterMontant($totalPaye) ?></span></div>
      <div class="detail-field"><label>Restant dû</label><span class="text-danger fw-700"><?= Utils::formaterMontant($restant) ?></span></div>
    </div></div>
  </div>
  <div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-cash-coin"></i> Paiement</span></div>
    <div class="card-body">
    <form method="POST" action="<?= BASE_URL ?>/ventes/traitement/paiement/ajouterPaiement.php">
      <input type="hidden" name="id_facture_client" value="<?= $idFac ?>">
      <div style="margin-bottom:14px;"><label class="form-label">Montant *</label>
        <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
          <input type="number" name="montant" class="form-control" step="1" min="1" max="<?= $restant ?>" value="<?= $restant ?>" required></div></div>
      <div style="margin-bottom:14px;"><label class="form-label">Mode de paiement *</label>
        <select name="mode_paiement" class="form-select" required>
          <option value="espèces">Espèces</option>
          <option value="chèque">Chèque</option>
          <option value="virement">Virement bancaire</option>
          <option value="mobile_money">Mobile Money</option>
          <option value="carte">Carte bancaire</option>
        </select></div>
      <div style="margin-bottom:14px;"><label class="form-label">Référence</label><input type="text" name="reference" class="form-control"></div>
      <div style="margin-bottom:14px;"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
      <button type="submit" class="btn btn-success" style="width:100%;"><i class="bi bi-check-circle"></i> Valider l'encaissement</button>
    </form>
    </div>
  </div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
