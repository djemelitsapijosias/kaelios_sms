<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/CommandeAchat.php';
require_once BASE_PATH . '/structure/model/Depot.php';
$titrePage = 'Nouvelle réception'; Auth::verifier();
if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$idCmd = (int)Utils::get('id_commande');
$commandes = (new CommandeAchat())->toutes();
$commandes = array_filter($commandes, fn($c)=>$c['statut']==='confirmée');
$depots = (new Depot())->actifs();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouvelle réception</h1></div>
  <a href="listeReceptions.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:620px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/approvisionnement/traitement/reception/ajouterReception.php">
  <div class="form-grid form-grid-2">
    <div style="grid-column:span 2"><label class="form-label">Commande confirmée *</label>
      <select name="id_commande_achat" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($commandes as $c): ?>
        <option value="<?= $c['id_commande_achat'] ?>" <?= $c['id_commande_achat']==$idCmd?'selected':'' ?>><?= htmlspecialchars($c['numero_commande'].' — '.$c['nom_fournisseur']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div style="grid-column:span 2"><label class="form-label">Dépôt de destination *</label>
      <select name="id_depot" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($depots as $d): ?>
        <option value="<?= $d['id_depot'] ?>"><?= htmlspecialchars($d['nom_depot']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div style="grid-column:span 2"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3" placeholder="Observations, état des marchandises..."></textarea></div>
  </div>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeReceptions.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-inbox-fill"></i> Enregistrer la réception</button>
  </div>
</form>
</div></div>
<div class="alert alert-info" style="max-width:620px;margin-top:16px;">
  <i class="bi bi-info-circle"></i> La réception met automatiquement à jour les quantités en stock via la procédure stockée.
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
