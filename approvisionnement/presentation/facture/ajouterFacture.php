<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/Fournisseur.php';
require_once BASE_PATH . '/approvisionnement/model/CommandeAchat.php';
$titrePage = 'Nouvelle facture fournisseur'; Auth::verifier();
if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$fournisseurs=(new Fournisseur())->actifs();
$commandes=(new CommandeAchat())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouvelle facture fournisseur</h1></div>
  <a href="listeFactures.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:800px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/approvisionnement/traitement/facture/ajouterFacture.php">
  <div class="form-grid form-grid-2">
    <div><label class="form-label">Fournisseur *</label>
      <select name="id_fournisseur" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($fournisseurs as $f): ?>
        <option value="<?= $f['id_fournisseur'] ?>"><?= htmlspecialchars($f['nom_fournisseur']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Commande liée</label>
      <select name="id_commande_achat" class="form-select">
        <option value="">— Aucune —</option>
        <?php foreach($commandes as $c): ?>
        <option value="<?= $c['id_commande_achat'] ?>"><?= htmlspecialchars($c['numero_commande']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">N° Facture fournisseur *</label><input type="text" name="numero_facture" class="form-control" required placeholder="FAC-FOUR-2024-001"></div>
    <div><label class="form-label">Date facture *</label><input type="date" name="date_facture" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
    <div><label class="form-label">Date échéance</label><input type="date" name="date_echeance" class="form-control"></div>
    <div><label class="form-label">Montant HT *</label>
      <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
        <input type="number" name="montant_ht" id="ht" class="form-control" step="1" min="0" value="0" required oninput="calcMontants()"></div></div>
    <div><label class="form-label">TVA (<?= DEVISE ?>)</label>
      <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
        <input type="number" name="montant_tva" id="tva" class="form-control" step="1" min="0" value="0" oninput="calcMontants()"></div></div>
    <div><label class="form-label">Montant TTC *</label>
      <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
        <input type="number" name="montant_ttc" id="ttc" class="form-control" step="1" min="0" value="0" required></div></div>
    <div style="grid-column:span 2"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeFactures.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form>
</div></div>
<script>
function calcMontants(){
  const ht=parseFloat(document.getElementById('ht').value)||0;
  const tva=parseFloat(document.getElementById('tva').value)||0;
  document.getElementById('ttc').value=Math.round(ht+tva);
}
</script>
<?php include BASE_PATH . '/common/Footer.php'; ?>
