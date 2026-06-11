<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Client.php';
require_once BASE_PATH . '/structure/model/Produit.php';
$titrePage='Nouvelle commande vente'; Auth::verifier();
if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$clients=(new Client())->actifs();
$produits=(new Produit())->actifs();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Nouvelle commande client</h1></div>
  <a href="listeCommandes.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
</div>
<div class="card"><div class="card-body">
<form method="POST" action="<?= BASE_URL ?>/ventes/traitement/commande/ajouterCommande.php">
  <div class="form-grid form-grid-3" style="margin-bottom:20px;">
    <div><label class="form-label">Client *</label>
      <select name="id_client" class="form-select" required>
        <option value="">— Sélectionner —</option>
        <?php foreach($clients as $c): ?>
        <option value="<?= $c['id_client'] ?>"><?= htmlspecialchars($c['nom_client']) ?></option>
        <?php endforeach; ?>
      </select></div>
    <div><label class="form-label">Date commande *</label><input type="date" name="date_commande" class="form-control" value="<?= date('Y-m-d') ?>" required></div>
    <div><label class="form-label">Livraison prévue</label><input type="date" name="date_livraison_prevue" class="form-control"></div>
    <div><label class="form-label">Remise globale (%)</label><input type="number" name="remise" class="form-control" step="0.01" min="0" max="100" value="0"></div>
    <div style="grid-column:span 2"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="2"></textarea></div>
  </div>
  <hr class="separator">

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;">
  <h3 style="font-size:14px;font-weight:600;">Lignes de commande</h3>
  <button type="button" onclick="addRow()" class="btn btn-sm btn-outline-primary"><i class="bi bi-plus-lg"></i> Ajouter ligne</button>
</div>
<div class="table-container"><table class="ligne-table">
  <thead><tr><th style="width:35%">Produit</th><th>Qté</th><th>Prix unit.</th><th>TVA %</th><th>Remise %</th><th>Total</th><th></th></tr></thead>
  <tbody id="rowsBody">
  <tr id="row-0">
    <td><select name="lignes[0][id_produit]" class="form-select" required onchange="fillPrix(0,this)">
      <option value="">— Produit —</option>
      <?php foreach($produits as $p): ?>
      <option value="<?= $p['id_produit'] ?>"><?= htmlspecialchars($p['code_produit'].' — '.$p['nom_produit']) ?></option>
      <?php endforeach; ?>
    </select></td>
    <td><input type="number" name="lignes[0][quantite]" class="form-control" min="1" value="1" required oninput="calcRow(0)" style="width:75px;"></td>
    <td><input type="number" name="lignes[0][prix_unitaire]" class="form-control" step="1" min="0" value="0" required oninput="calcRow(0)" style="width:105px;"></td>
    <td><input type="number" name="lignes[0][tva]" class="form-control" step="0.01" min="0" max="100" value="0" oninput="calcRow(0)" style="width:65px;"></td>
    <td><input type="number" name="lignes[0][remise_ligne]" class="form-control" step="0.01" min="0" max="100" value="0" oninput="calcRow(0)" style="width:65px;"></td>
    <td><span class="row-total fw-600" style="white-space:nowrap;">0 <?= DEVISE ?></span></td>
    <td><button type="button" onclick="delRow(0)" class="btn btn-icon delete btn-del"><i class="bi bi-trash"></i></button></td>
  </tr>
  </tbody>
  <tfoot><tr style="background:var(--gray-50);">
    <td colspan="5" style="text-align:right;padding:10px 14px;font-weight:600;">Total TTC</td>
    <td style="padding:10px 14px;" id="grandTotal" class="fw-700 text-brand">0 <?= DEVISE ?></td>
    <td></td>
  </tr></tfoot>
</table></div>

  <div class="separator"></div>
  <div style="display:flex;gap:8px;justify-content:flex-end;">
    <a href="listeCommandes.php" class="btn btn-secondary">Annuler</a>
    <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Créer la commande</button>
  </div>
</form></div></div>

<script>
const PRODUITS = <?php
  $pmap=[];
  foreach($produits as $p) $pmap[$p['id_produit']]=['prix'=>(float)$p['prix_vente'],'tva'=>(float)$p['tva'],'unite'=>$p['unite_mesure']];
  echo json_encode($pmap);
?>;
const DEVISE='<?= DEVISE ?>';
let rowCount=1;
function fillPrix(idx,sel){
  const pid=sel.value; if(!pid||!PRODUITS[pid]) return;
  const r=document.getElementById('row-'+idx);
  r.querySelector('[name$="[prix_unitaire]"]').value=PRODUITS[pid].prix;
  r.querySelector('[name$="[tva]"]').value=PRODUITS[pid].tva;
  calcRow(idx);
}
function calcRow(idx){
  const r=document.getElementById('row-'+idx); if(!r) return;
  const q=parseFloat(r.querySelector('[name$="[quantite]"]').value)||0;
  const p=parseFloat(r.querySelector('[name$="[prix_unitaire]"]').value)||0;
  const t=parseFloat(r.querySelector('[name$="[tva]"]').value)||0;
  const rem=parseFloat(r.querySelector('[name$="[remise_ligne]"]').value)||0;
  const mt=q*p*(1+t/100)*(1-rem/100);
  r.querySelector('.row-total').textContent=Math.round(mt).toLocaleString('fr-FR')+' '+DEVISE;
  calcTotal();
}
function calcTotal(){
  let tot=0;
  document.querySelectorAll('.row-total').forEach(el=>{ tot+=parseFloat(el.textContent.replace(/[^0-9]/g,''))||0; });
  document.getElementById('grandTotal').textContent=Math.round(tot).toLocaleString('fr-FR')+' '+DEVISE;
}
function addRow(){
  const idx=rowCount++;
  const clone=document.getElementById('row-0').cloneNode(true);
  clone.id='row-'+idx;
  clone.querySelectorAll('input,select').forEach(el=>{
    el.name=el.name.replace('[0]','['+idx+']');
    if(el.tagName==='SELECT') el.value='';
    else el.value=el.name.includes('quantite')?'1':'0';
  });
  clone.querySelector('select').setAttribute('onchange','fillPrix('+idx+',this)');
  clone.querySelectorAll('[oninput]').forEach(el=>el.setAttribute('oninput','calcRow('+idx+')'));
  clone.querySelector('.btn-del').setAttribute('onclick','delRow('+idx+')');
  clone.querySelector('.row-total').textContent='0 '+DEVISE;
  document.getElementById('rowsBody').appendChild(clone);
}
function delRow(idx){
  const r=document.getElementById('row-'+idx);
  if(r && document.querySelectorAll('#rowsBody tr').length>1){ r.remove(); calcTotal(); }
}
</script>

<?php include BASE_PATH . '/common/Footer.php'; ?>
