<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Famille.php';
$titrePage='Nouveau produit'; Auth::verifier();
if(!Auth::peutEcrire('STOCK')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$familles=(new Famille())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouveau produit</h1></div>
  <a href="listeProduits.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:900px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/structure/traitement/produit/ajouterProduit.php">
  <div class="form-grid form-grid-3">
    <div><label class="form-label">Code *</label><input type="text" name="code_produit" class="form-control" required placeholder="PRD-001"></div>
    <div style="grid-column:span 2"><label class="form-label">Désignation *</label><input type="text" name="nom_produit" class="form-control" required></div>
    <div><label class="form-label">Famille</label>
      <select name="id_famille" class="form-select">
        <option value="">— Aucune —</option>
        <?php foreach($familles as $f): ?>
        <option value="<?= $f['id_famille'] ?>"><?= htmlspecialchars($f['nom_famille']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Unité de mesure *</label>
      <select name="unite_mesure" class="form-select" required>
        <option value="unité">Unité</option>
        <option value="kg">Kilogramme</option>
        <option value="g">Gramme</option>
        <option value="litre">Litre</option>
        <option value="m">Mètre</option>
        <option value="m²">Mètre carré</option>
        <option value="boîte">Boîte</option>
        <option value="sac">Sac</option>
        <option value="carton">Carton</option>
        <option value="lot">Lot</option>
      </select></div>
    <div><label class="form-label">TVA (%)</label><input type="number" name="tva" class="form-control" step="0.01" min="0" max="100" value="19.25"></div>
    <div><label class="form-label">Prix d'achat *</label>
      <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
        <input type="number" name="prix_achat" class="form-control" step="1" min="0" value="0" required></div></div>
    <div><label class="form-label">Prix de vente *</label>
      <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
        <input type="number" name="prix_vente" class="form-control" step="1" min="0" value="0" required></div></div>
    <div><label class="form-label">Stock minimum</label><input type="number" name="stock_min" class="form-control" step="1" min="0" value="5"></div>
    <div style="grid-column:span 3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeProduits.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
