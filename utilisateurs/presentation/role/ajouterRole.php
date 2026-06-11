<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

$titrePage='Nouveau rôle'; Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
$selPerms=[];
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouveau rôle</h1></div>
  <a href="listeRoles.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:800px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/utilisateurs/traitement/role/ajouterRole.php">
  <div class="form-grid form-grid-2" style="margin-bottom:16px;">
    <div><label class="form-label">Code *</label><input type="text" name="code_role" class="form-control" required placeholder="GESTIONNAIRE" style="text-transform:uppercase;"></div>
    <div><label class="form-label">Nom *</label><input type="text" name="nom_role" class="form-control" required></div>
    <div style="grid-column:span 2"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
  </div>
  <div class="separator"></div>
  <h3 style="font-size:14px;font-weight:600;margin-bottom:8px;">Permissions</h3>

<?php
$toutesPerms = [
  'APPRO_LIRE'=>'Appro: Lire','APPRO_ECRIRE'=>'Appro: Écrire','APPRO_SUPPRIMER'=>'Appro: Supprimer',
  'VENTE_LIRE'=>'Vente: Lire','VENTE_ECRIRE'=>'Vente: Écrire','VENTE_SUPPRIMER'=>'Vente: Supprimer',
  'STOCK_LIRE'=>'Stock: Lire','STOCK_ECRIRE'=>'Stock: Écrire','STOCK_SUPPRIMER'=>'Stock: Supprimer',
];
?>
<div class="form-grid form-grid-3" style="margin-top:10px;">
  <?php foreach($toutesPerms as $code=>$label): ?>
  <label style="display:flex;align-items:center;gap:8px;padding:8px;background:var(--gray-50);border-radius:var(--radius-sm);cursor:pointer;">
    <input type="checkbox" name="permissions[]" value="<?= $code ?>"
      <?= isset($selPerms) && in_array($code,$selPerms)?'checked':'' ?>
      style="width:16px;height:16px;accent-color:var(--brand-600);">
    <span style="font-size:13px;"><?= $label ?></span>
  </label>
  <?php endforeach; ?>
</div>

  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeRoles.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Créer le rôle</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
