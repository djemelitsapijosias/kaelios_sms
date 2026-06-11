<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Client.php';
require_once BASE_PATH . '/structure/model/CategorieClient.php';
$titrePage='Modifier client'; Auth::verifier();
if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$id=(int)Utils::get('id'); $c=(new Client())->parId($id);
if(!$c){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('ventes/presentation/client/listeClients.php'); }
$cats=(new CategorieClient())->toutes();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Modifier client</h1><p class="page-subtitle"><?= htmlspecialchars($c['nom_client']) ?></p></div>
  <a href="listeClients.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:820px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/ventes/traitement/client/modifierClient.php">
  <input type="hidden" name="id" value="<?= $id ?>">
  <div class="form-grid form-grid-2">
    <div><label class="form-label">Code *</label><input type="text" name="code_client" class="form-control" required value="<?= htmlspecialchars($c['code_client']) ?>"></div>
    <div><label class="form-label">Nom *</label><input type="text" name="nom_client" class="form-control" required value="<?= htmlspecialchars($c['nom_client']) ?>"></div>
    <div><label class="form-label">Téléphone</label><input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($c['telephone']??'') ?>"></div>
    <div><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($c['email']??'') ?>"></div>
    <div><label class="form-label">Contact</label><input type="text" name="contact" class="form-control" value="<?= htmlspecialchars($c['contact']??'') ?>"></div>
    <div><label class="form-label">Catégorie</label>
      <select name="id_categorie_client" class="form-select">
        <option value="">— Aucune —</option>
        <?php foreach($cats as $cat): ?>
        <option value="<?= $cat['id_categorie_client'] ?>" <?= $c['id_categorie_client']==$cat['id_categorie_client']?'selected':'' ?>><?= htmlspecialchars($cat['nom_categorie']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Limite crédit</label><input type="number" name="limite_credit" class="form-control" value="<?= $c['limite_credit']??0 ?>"></div>
    <div><label class="form-label">Statut</label>
      <select name="actif" class="form-select">
        <option value="1" <?= $c['actif']?'selected':'' ?>>Actif</option>
        <option value="0" <?= !$c['actif']?'selected':'' ?>>Inactif</option>
      </select></div>
    <div style="grid-column:span 2"><label class="form-label">Adresse</label><textarea name="adresse" class="form-control" rows="2"><?= htmlspecialchars($c['adresse']??'') ?></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeClients.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
