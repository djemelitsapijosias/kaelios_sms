<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Role.php';
$titrePage='Modifier rôle'; Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
$id=(int)Utils::get('id'); $m=new Role();
$r=$m->parId($id);
if(!$r){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('utilisateurs/presentation/role/listeRoles.php'); }
$selPerms=$m->permissions($id);
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Modifier rôle</h1><p class="page-subtitle"><?= htmlspecialchars($r['code_role']) ?></p></div>
  <a href="listeRoles.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:800px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/utilisateurs/traitement/role/modifierRole.php">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="form-grid form-grid-2" style="margin-bottom:16px;">
    <div><label class="form-label">Code *</label><input type="text" name="code_role" class="form-control" required value="<?= htmlspecialchars($r['code_role']) ?>"></div>
    <div><label class="form-label">Nom *</label><input type="text" name="nom_role" class="form-control" required value="<?= htmlspecialchars($r['nom_role']) ?>"></div>
    <div style="grid-column:span 2"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="2"><?= htmlspecialchars($r['description']??'') ?></textarea></div>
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
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
