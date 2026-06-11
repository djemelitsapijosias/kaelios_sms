<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Produit.php';
require_once BASE_PATH . '/structure/model/Stock.php';
require_once BASE_PATH . '/ventes/model/Client.php';
$titrePage='Caisse — Vente au comptant'; Auth::verifier();
if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$produits=(new Produit())->actifs();
$clients=(new Client())->actifs();
$stocks=(new Stock())->tout();
$stockMap=[];
foreach($stocks as $s) $stockMap[$s['id_produit']]=max(($stockMap[$s['id_produit']]??0),(int)$s['quantite']);
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title"><i class="bi bi-bag-check"></i> Caisse — Point de vente</h1></div>
  <div class="page-actions">
    <button onclick="viderPanier()" class="btn btn-secondary"><i class="bi bi-trash"></i> Vider</button>
    <button onclick="validerVente()" class="btn btn-success" id="btnValider" disabled><i class="bi bi-check-circle"></i> Valider la vente</button>
  </div>
</div>

<div class="pos-layout">
  <!-- Produits -->
  <div class="pos-products">
    <div style="display:flex;gap:10px;align-items:center;">
      <div class="search-box flex-1"><i class="bi bi-search"></i>
        <input type="text" id="posSearch" class="form-control" placeholder="Rechercher un produit..." oninput="filterProduits(this.value)"></div>
      <select id="filtreCat" class="form-select" style="max-width:180px;" onchange="filterProduits(document.getElementById('posSearch').value)">
        <option value="">Toutes catégories</option>
        <?php $cats=[]; foreach($produits as $p) $cats[$p['id_categorie']]=$p['nom_categorie']??''; foreach($cats as $id=>$nom): ?>
        <option value="<?= $id ?>"><?= htmlspecialchars($nom) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="pos-products-grid" id="produitsGrid">
      <?php foreach($produits as $p):
        $stock=$stockMap[$p['id_produit']]??0;
      ?>
      <div class="pos-product-card" data-id="<?= $p['id_produit'] ?>"
           data-nom="<?= htmlspecialchars($p['nom_produit']) ?>"
           data-prix="<?= $p['prix_vente'] ?>"
           data-cat="<?= $p['id_categorie'] ?>"
           data-code="<?= htmlspecialchars($p['code_produit']) ?>"
           data-stock="<?= $stock ?>"
           onclick="ajouterAuPanier(this)"
           <?= $stock<=0 ? 'style="opacity:0.4;pointer-events:none;" title="Rupture de stock"' : '' ?>>
        <div class="prod-name"><?= htmlspecialchars($p['nom_produit']) ?></div>
        <div class="prod-price"><?= number_format((float)$p['prix_vente'],0,',',' ') ?> <?= DEVISE ?></div>
        <div class="prod-stock"><?= $stock<=0?'Rupture':$stock.' en stock' ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Panier -->
  <div class="pos-cart">
    <div class="pos-cart-header"><i class="bi bi-cart3"></i> Panier <span id="cartCount" class="badge badge-brand">0</span></div>
    <div class="pos-cart-items" id="cartItems">
      <div style="text-align:center;padding:40px;color:var(--text-muted);">
        <i class="bi bi-cart" style="font-size:32px;opacity:0.3;display:block;margin-bottom:8px;"></i>
        Sélectionnez des produits
      </div>
    </div>
    <div class="pos-cart-footer">
      <div class="cart-total-row"><span>Sous-total</span><span id="sousTotal">0 <?= DEVISE ?></span></div>
      <div style="margin:8px 0;"><label class="form-label">Remise (%)</label>
        <input type="number" id="remiseGlobale" class="form-control" min="0" max="100" value="0" oninput="updateTotals()" style="width:100px;"></div>
      <div class="cart-total-row"><span class="cart-total-label">Total TTC</span><span class="cart-total-final" id="totalFinal">0 <?= DEVISE ?></span></div>
      <div class="separator"></div>
      <div style="margin-bottom:8px;"><label class="form-label">Client (optionnel)</label>
        <select id="clientSelect" class="form-select">
          <option value="">— Comptant anonyme —</option>
          <?php foreach($clients as $c): ?>
          <option value="<?= $c['id_client'] ?>"><?= htmlspecialchars($c['nom_client']) ?></option>
          <?php endforeach; ?>
        </select></div>
      <div style="margin-bottom:8px;"><label class="form-label">Mode de paiement</label>
        <select id="modePaiement" class="form-select">
          <option value="espèces">Espèces</option>
          <option value="mobile_money">Mobile Money</option>
          <option value="carte">Carte bancaire</option>
          <option value="chèque">Chèque</option>
        </select></div>
      <div><label class="form-label">Montant reçu</label>
        <div class="input-group"><span class="input-addon"><?= DEVISE ?></span>
          <input type="number" id="montantRecu" class="form-control" min="0" value="0" oninput="calcMonnaie()"></div></div>
      <div class="cart-total-row" style="margin-top:6px;">
        <span class="text-muted text-small">Monnaie à rendre</span>
        <span class="fw-600 text-success" id="monnaie">0 <?= DEVISE ?></span>
      </div>
    </div>
  </div>
</div>

<!-- Modal reçu -->
<div id="modalRecu" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:300;align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:14px;padding:32px;max-width:400px;width:100%;box-shadow:var(--shadow-lg);">
    <div style="text-align:center;margin-bottom:20px;">
      <i class="bi bi-check-circle-fill" style="font-size:48px;color:#10b981;"></i>
      <h2 style="margin:12px 0 4px;font-size:20px;font-weight:700;">Vente enregistrée !</h2>
      <p id="recuInfo" style="color:var(--text-secondary);"></p>
    </div>
    <div style="display:flex;gap:8px;">
      <button onclick="imprimerRecu()" class="btn btn-secondary flex-1"><i class="bi bi-printer"></i> Imprimer</button>
      <button onclick="nouvelleVente()" class="btn btn-primary flex-1"><i class="bi bi-plus-lg"></i> Nouvelle vente</button>
    </div>
  </div>
</div>

<div id="recuPrint" style="display:none;"></div>

<script>
const DEVISE = '<?= DEVISE ?>';
const BASE_URL = '<?= BASE_URL ?>';
let panier = [];

function fmt(n){ return Math.round(n).toLocaleString('fr-FR')+' '+DEVISE; }

function filterProduits(q){
  const cat=document.getElementById('filtreCat').value;
  q=q.toLowerCase();
  document.querySelectorAll('.pos-product-card').forEach(el=>{
    const nom=el.dataset.nom.toLowerCase();
    const code=el.dataset.code.toLowerCase();
    const elCat=el.dataset.cat;
    const visible=(q===''||(nom.includes(q)||code.includes(q))) && (cat===''||elCat===cat);
    el.style.display=visible?'':'none';
  });
}

function ajouterAuPanier(el){
  const id=el.dataset.id;
  const nom=el.dataset.nom;
  const prix=parseFloat(el.dataset.prix);
  const stock=parseInt(el.dataset.stock);
  const existing=panier.find(i=>i.id===id);
  if(existing){
    if(existing.qty>=stock){ alert('Stock insuffisant !'); return; }
    existing.qty++;
  } else { panier.push({id,nom,prix,qty:1,stock}); }
  renderPanier();
}

function renderPanier(){
  const container=document.getElementById('cartItems');
  document.getElementById('cartCount').textContent=panier.reduce((s,i)=>s+i.qty,0);
  document.getElementById('btnValider').disabled=panier.length===0;
  if(panier.length===0){
    container.innerHTML='<div style="text-align:center;padding:40px;color:var(--text-muted);"><i class="bi bi-cart" style="font-size:32px;opacity:0.3;display:block;margin-bottom:8px;"></i>Sélectionnez des produits</div>';
    updateTotals(); return;
  }
  container.innerHTML=panier.map(item=>`
    <div class="pos-cart-item">
      <div style="flex:1;">
        <div class="cart-item-name">${item.nom}</div>
        <div style="font-size:11px;color:var(--text-muted);">${fmt(item.prix)} / unité</div>
      </div>
      <div class="cart-item-qty">
        <button class="qty-btn" onclick="chgQty('${item.id}',-1)">−</button>
        <span style="min-width:24px;text-align:center;font-weight:600;">${item.qty}</span>
        <button class="qty-btn" onclick="chgQty('${item.id}',1)">+</button>
      </div>
      <div style="min-width:90px;text-align:right;">
        <div class="fw-600">${fmt(item.prix*item.qty)}</div>
        <button onclick="retirerDuPanier('${item.id}')" style="background:none;border:none;color:var(--danger-text);cursor:pointer;font-size:12px;"><i class="bi bi-x"></i> Retirer</button>
      </div>
    </div>`).join('');
  updateTotals();
}

function chgQty(id, delta){
  const item=panier.find(i=>i.id===id);
  if(!item) return;
  item.qty+=delta;
  if(item.qty<=0) retirerDuPanier(id);
  else if(item.qty>item.stock){ item.qty=item.stock; alert('Stock max atteint.'); }
  else renderPanier();
}

function retirerDuPanier(id){ panier=panier.filter(i=>i.id!==id); renderPanier(); }
function viderPanier(){ panier=[]; renderPanier(); }

function updateTotals(){
  const sous=panier.reduce((s,i)=>s+i.prix*i.qty,0);
  const rem=parseFloat(document.getElementById('remiseGlobale').value)||0;
  const total=sous*(1-rem/100);
  document.getElementById('sousTotal').textContent=fmt(sous);
  document.getElementById('totalFinal').textContent=fmt(total);
  calcMonnaie();
}

function calcMonnaie(){
  const total=parseFloat(document.getElementById('totalFinal').textContent.replace(/[^0-9]/g,''))||0;
  const recu=parseFloat(document.getElementById('montantRecu').value)||0;
  document.getElementById('monnaie').textContent=fmt(Math.max(0,recu-total));
}

function validerVente(){
  if(panier.length===0) return;
  const total=parseFloat(document.getElementById('totalFinal').textContent.replace(/[^0-9]/g,''))||0;
  const rem=parseFloat(document.getElementById('remiseGlobale').value)||0;
  const mode=document.getElementById('modePaiement').value;
  const clientId=document.getElementById('clientSelect').value;
  const data={panier:panier,montant_total:total,remise:rem,mode_paiement:mode,id_client:clientId};
  fetch(BASE_URL+'/ventes/traitement/caisse/enregistrerVente.php',{
    method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data)
  })
  .then(r=>r.json())
  .then(res=>{
    if(res.succes){
      document.getElementById('recuInfo').textContent=`Montant: ${fmt(total)} — Mode: ${mode}`;
      document.getElementById('modalRecu').style.display='flex';
      window._lastVente={panier:[...panier],total,mode,rem};
    } else { alert('Erreur: '+res.message); }
  })
  .catch(()=>alert('Erreur réseau.'));
}

function imprimerRecu(){
  const v=window._lastVente;
  const date=new Date().toLocaleString('fr-FR');
  let lignes=v.panier.map(i=>`<tr><td>${i.nom}</td><td style="text-align:right;">${i.qty}</td><td style="text-align:right;">${Math.round(i.prix*i.qty).toLocaleString('fr-FR')}</td></tr>`).join('');
  const html=`<html><head><title>Reçu</title><style>body{font-family:monospace;max-width:300px;margin:auto;font-size:13px}h2{text-align:center}table{width:100%}td{padding:2px 4px}hr{border:1px dashed}</style></head>
    <body><h2>KAELIOS SMS</h2><p style="text-align:center;">Reçu de vente<br>${date}</p><hr>
    <table><thead><tr><th>Produit</th><th>Qté</th><th>Montant</th></tr></thead><tbody>${lignes}</tbody></table>
    <hr><p><strong>Total: ${Math.round(v.total).toLocaleString('fr-FR')} <?= DEVISE ?></strong></p>
    <p>Mode: ${v.mode}</p><p style="text-align:center;margin-top:16px;">Merci de votre achat !</p></body></html>`;
  const w=window.open('','_blank','width=350,height=500');
  w.document.write(html); w.document.close(); w.print();
}

function nouvelleVente(){
  document.getElementById('modalRecu').style.display='none';
  viderPanier();
  document.getElementById('montantRecu').value=0;
  document.getElementById('remiseGlobale').value=0;
}
</script>
<?php include BASE_PATH . '/common/Footer.php'; ?>
