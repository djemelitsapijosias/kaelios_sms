<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/CommandeVente.php';
require_once BASE_PATH . '/structure/model/Depot.php';
require_once BASE_PATH . '/structure/model/Produit.php';
$titrePage='Nouveau retour'; Auth::verifier();
if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$commandes=(new CommandeVente())->toutes();
$commandes=array_filter($commandes,fn($c)=>$c['statut']==='livrée'||$c['statut']==='confirmée');
$depots=(new Depot())->actifs();
$produits=(new Produit())->actifs();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouveau retour client</h1></div>
  <a href="listeRetours.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card" style="max-width:820px;"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/ventes/traitement/retour/ajouterRetour.php">
  <div class="form-grid form-grid-2" style="margin-bottom:16px;">
    <div><label class="form-label">Commande *</label>
      <select name="id_commande_vente" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($commandes as $c): ?>
        <option value="<?= $c['id_commande_vente'] ?>"><?= htmlspecialchars($c['numero_commande'].' — '.$c['nom_client']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Dépôt retour *</label>
      <select name="id_depot" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($depots as $d): ?>
        <option value="<?= $d['id_depot'] ?>"><?= htmlspecialchars($d['nom_depot']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Date retour *</label><input type="date" name="date_retour" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
    <div><label class="form-label">Motif</label><input type="text" name="motif" class="form-control" placeholder="Raison du retour"></div>
  </div>
  <hr class="separator">
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
    <h3 style="font-size:14px;font-weight:600;">Produits retournés</h3>
    <button type="button" onclick="addRetRow()" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg"></i> Ajouter</button>
  </div>
  <table class="ligne-table">
    <thead><tr><th style="width:60%">Produit</th><th>Quantité</th><th></th></tr></thead>
    <tbody id="retBody">
    <tr id="ret-0">
      <td><select name="produits[0][id_produit]" class="form-select" required>
        <option value="">— Produit —</option>
        <?php foreach($produits as $p): ?>
        <option value="<?= $p['id_produit'] ?>"><?= htmlspecialchars($p['code_produit'].' — '.$p['nom_produit']) ?></option>
        <?php endforeach; ?>
      </select></td>
      <td><input type="number" name="produits[0][quantite]" class="form-control" min="1" value="1" required style="width:80px;"></td>
      <td><button type="button" onclick="delRetRow(0)" class="btn btn-icon delete"><i class="bi bi-trash"></i></button></td>
    </tr>
    </tbody>
  </table>
  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeRetours.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Enregistrer</button>
  </div>
</form></div></div>
<script>
let retCount=1;
function addRetRow(){
  const idx=retCount++;
  const clone=document.getElementById('ret-0').cloneNode(true);
  clone.id='ret-'+idx;
  clone.querySelectorAll('[name]').forEach(el=>{el.name=el.name.replace('[0]','['+idx+']'); if(el.tagName==='SELECT')el.value=''; else el.value=1;});
  clone.querySelector('button').setAttribute('onclick','delRetRow('+idx+')');
  document.getElementById('retBody').appendChild(clone);
}
function delRetRow(idx){
  const r=document.getElementById('ret-'+idx);
  if(r && document.querySelectorAll('#retBody tr').length>1) r.remove();
}
</script>
<?php include BASE_PATH . '/common/Footer.php'; ?>
