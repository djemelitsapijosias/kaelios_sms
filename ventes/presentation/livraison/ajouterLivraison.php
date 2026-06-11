<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/CommandeVente.php';
require_once BASE_PATH . '/structure/model/Depot.php';
$titrePage='Nouvelle livraison'; Auth::verifier();
if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$idCmd=(int)Utils::get('id_commande');
$commandes=(new CommandeVente())->toutes();
$commandes=array_filter($commandes,fn($c)=>$c['statut']==='confirmée');
$depots=(new Depot())->actifs();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouvelle livraison</h1></div>
  <a href="listeLivraisons.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:620px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/ventes/traitement/livraison/ajouterLivraison.php">
  <div class="form-grid form-grid-2">
    <div style="grid-column:span 2"><label class="form-label">Commande confirmée *</label>
      <select name="id_commande_vente" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($commandes as $c): ?>
        <option value="<?= $c['id_commande_vente'] ?>" <?= $c['id_commande_vente']==$idCmd?'selected':'' ?>><?= htmlspecialchars($c['numero_commande'].' — '.$c['nom_client']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div style="grid-column:span 2"><label class="form-label">Dépôt source *</label>
      <select name="id_depot" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($depots as $d): ?>
        <option value="<?= $d['id_depot'] ?>"><?= htmlspecialchars($d['nom_depot']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div style="grid-column:span 2"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3"></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeLivraisons.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-bicycle"></i> Enregistrer la livraison</button>
  </div>
</form></div></div>
<div class="alert alert-info" style="max-width:620px;margin-top:16px;">
  <i class="bi bi-info-circle"></i> La livraison décrémente automatiquement le stock via la procédure stockée.
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
