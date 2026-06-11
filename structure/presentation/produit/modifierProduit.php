<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Produit.php';
require_once BASE_PATH . '/structure/model/Famille.php';
$titrePage='Modifier produit'; Auth::verifier();
if(!Auth::peutEcrire('STOCK')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$id=(int)Utils::get('id'); $p=(new Produit())->parId($id);
if(!$p){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('structure/presentation/produit/listeProduits.php'); }
$familles=(new Famille())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Modifier produit</h1><p class="page-subtitle"><?= htmlspecialchars($p['nom_produit']) ?></p></div>
  <a href="listeProduits.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:900px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/structure/traitement/produit/modifierProduit.php">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="form-grid form-grid-3">
    <div><label class="form-label">Code *</label><input type="text" name="code_produit" class="form-control" required value="<?= htmlspecialchars($p['code_produit']) ?>"></div>
    <div style="grid-column:span 2"><label class="form-label">Désignation *</label><input type="text" name="nom_produit" class="form-control" required value="<?= htmlspecialchars($p['nom_produit']) ?>"></div>
    <div><label class="form-label">Famille</label>
      <select name="id_famille" class="form-select">
        <option value="">— Aucune —</option>
        <?php foreach($familles as $f): ?>
        <option value="<?= $f['id_famille'] ?>" <?= $p['id_famille']==$f['id_famille']?'selected':'' ?>><?= htmlspecialchars($f['nom_famille']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Unité *</label>
      <select name="unite_mesure" class="form-select" required>
        <?php foreach(['unité','kg','g','litre','m','m²','boîte','sac','carton','lot'] as $u): ?>
        <option value="<?= $u ?>" <?= $p['unite_mesure']===$u?'selected':'' ?>><?= $u ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">TVA (%)</label><input type="number" name="tva" class="form-control" step="0.01" min="0" max="100" value="<?= $p['tva'] ?>"></div>
    <div><label class="form-label">Prix achat *</label>
      <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
        <input type="number" name="prix_achat" class="form-control" step="1" min="0" value="<?= $p['prix_achat'] ?>" required></div></div>
    <div><label class="form-label">Prix vente *</label>
      <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
        <input type="number" name="prix_vente" class="form-control" step="1" min="0" value="<?= $p['prix_vente'] ?>" required></div></div>
    <div><label class="form-label">Stock min.</label><input type="number" name="stock_min" class="form-control" value="<?= $p['stock_min']??5 ?>"></div>
    <div><label class="form-label">Statut</label>
      <select name="actif" class="form-select">
        <option value="1" <?= $p['actif']?'selected':'' ?>>Actif</option>
        <option value="0" <?= !$p['actif']?'selected':'' ?>>Inactif</option>
      </select></div>
    <div style="grid-column:span 3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($p['description']??'') ?></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeProduits.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
