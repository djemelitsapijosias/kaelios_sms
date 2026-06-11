<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Client.php';
require_once BASE_PATH . '/ventes/model/CommandeVente.php';
$titrePage='Nouvelle facture client'; Auth::verifier();
if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$clients=(new Client())->actifs();
$commandes=(new CommandeVente())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouvelle facture client</h1></div>
  <a href="listeFactures.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:800px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/ventes/traitement/facture/ajouterFacture.php">
  <div class="form-grid form-grid-2">
    <div><label class="form-label">Client *</label>
      <select name="id_client" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($clients as $c): ?>
        <option value="<?= $c['id_client'] ?>"><?= htmlspecialchars($c['nom_client']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Commande liée</label>
      <select name="id_commande_vente" class="form-select">
        <option value="">— Aucune —</option>
        <?php foreach($commandes as $c): ?>
        <option value="<?= $c['id_commande_vente'] ?>"><?= htmlspecialchars($c['numero_commande']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Date facture *</label><input type="date" name="date_facture" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
    <div><label class="form-label">Date échéance</label><input type="date" name="date_echeance" class="form-control"></div>
    <div><label class="form-label">Montant HT *</label>
      <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
        <input type="number" name="montant_ht" id="ht" class="form-control" step="1" min="0" value="0" required oninput="calcTTC()"></div></div>
    <div><label class="form-label">TVA</label>
      <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
        <input type="number" name="montant_tva" id="tva_m" class="form-control" step="1" min="0" value="0" oninput="calcTTC()"></div></div>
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
</form></div></div>
<script>function calcTTC(){ document.getElementById('ttc').value=Math.round((parseFloat(document.getElementById('ht').value)||0)+(parseFloat(document.getElementById('tva_m').value)||0)); }</script>
<?php include BASE_PATH . '/common/Footer.php'; ?>
