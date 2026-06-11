<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Produit.php';
require_once BASE_PATH . '/structure/model/Depot.php';
$titrePage='Entrée manuelle en stock'; Auth::verifier();
if(!Auth::peutEcrire('STOCK')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$produits=(new Produit())->actifs();
$depots=(new Depot())->actifs();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Entrée manuelle en stock</h1></div>
  <a href="listeStock.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:640px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/structure/traitement/stock/entreeStock.php">
  <div class="form-grid form-grid-2">
    <div style="grid-column:span 2"><label class="form-label">Produit *</label>
      <select name="id_produit" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($produits as $p): ?>
        <option value="<?= $p['id_produit'] ?>"><?= htmlspecialchars($p['code_produit'].' — '.$p['nom_produit']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div style="grid-column:span 2"><label class="form-label">Dépôt *</label>
      <select name="id_depot" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($depots as $d): ?>
        <option value="<?= $d['id_depot'] ?>"><?= htmlspecialchars($d['nom_depot']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Type d'entrée *</label>
      <select name="type_mouvement" class="form-select" required>
        <option value="entree_don">Don / Donation</option>
        <option value="ajustement_pos">Ajustement positif</option>
        <option value="ajustement_neg">Ajustement négatif</option>
      </select></div>
    <div><label class="form-label">Quantité *</label><input type="number" name="quantite" class="form-control" min="1" required></div>
    <div style="grid-column:span 2"><label class="form-label">Notes / Motif</label><textarea name="notes" class="form-control" rows="3" placeholder="Raison de l'entrée..."></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeStock.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer l'entrée</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
