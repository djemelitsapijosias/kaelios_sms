<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/CategorieClient.php';
$titrePage='Nouveau client'; Auth::verifier();
if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$cats=(new CategorieClient())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouveau client</h1></div>
  <a href="listeClients.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:820px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/ventes/traitement/client/ajouterClient.php">
  <div class="form-grid form-grid-2">
    <div><label class="form-label">Code *</label><input type="text" name="code_client" class="form-control" required placeholder="CLI-001"></div>
    <div><label class="form-label">Nom / Raison sociale *</label><input type="text" name="nom_client" class="form-control" required></div>
    <div><label class="form-label">Téléphone</label><input type="text" name="telephone" class="form-control"></div>
    <div><label class="form-label">Email</label><input type="email" name="email" class="form-control"></div>
    <div><label class="form-label">Contact</label><input type="text" name="contact" class="form-control"></div>
    <div><label class="form-label">Catégorie</label>
      <select name="id_categorie_client" class="form-select">
        <option value="">— Aucune —</option>
        <?php foreach($cats as $cat): ?>
        <option value="<?= $cat['id_categorie_client'] ?>"><?= htmlspecialchars($cat['nom_categorie']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Limite de crédit (<?= DEVISE ?>)</label>
      <input type="number" name="limite_credit" class="form-control" step="1" min="0" value="0"></div>
    <div style="grid-column:span 2"><label class="form-label">Adresse</label><textarea name="adresse" class="form-control" rows="2"></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeClients.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
