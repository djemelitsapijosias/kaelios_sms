<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Stock.php';
require_once BASE_PATH . '/structure/model/Depot.php';
$titrePage='État du stock'; Auth::verifier();
$depots=(new Depot())->tous();
$idDepot=(int)Utils::get('depot');
$model=new Stock();
$items=$idDepot>0 ? $model->parDepot($idDepot) : $model->tout();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">État du stock</h1></div>
  <div class="page-actions">
    <?php if(Auth::peutEcrire('STOCK')): ?>
    <a href="entreeStock.php" class="btn btn-primary"><i class="bi bi-box-arrow-in-down"></i> Entrée manuelle</a>
    <?php endif; ?>
  </div>
</div>

<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);margin-bottom:20px;">
  <?php $stats=$model->statistiques();
    $etatMap=[
      ['critiques','Critiques','danger'],['faibles','Faibles','warning'],
      ['normaux','Normaux','success'],['ruptures','Ruptures','rupture']
    ];
    foreach($etatMap as $e):
  ?>
  <div class="stat-card <?= $e[2] ?>">
    <div class="stat-value"><?= $stats[$e[0]]??0 ?></div>
    <div class="stat-label"><?= $e[1] ?></div>
  </div>
  <?php endforeach; ?>
</div>

<div class="card">
  <div class="filter-bar">
    <div class="search-box flex-1"><i class="bi bi-search"></i>
      <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher un produit..."></div>
    <select class="form-select" style="max-width:200px;" onchange="location.href='listeStock.php?depot='+this.value">
      <option value="0" <?= $idDepot===0?'selected':'' ?>>Tous les dépôts</option>
      <?php foreach($depots as $d): ?>
      <option value="<?= $d['id_depot'] ?>" <?= $d['id_depot']==$idDepot?'selected':'' ?>><?= htmlspecialchars($d['nom_depot']) ?></option>
      <?php endforeach; ?>
    </select>
    <select class="form-select" style="max-width:160px;" id="filtreEtat" onchange="filtrerEtat(this.value)">
      <option value="">Tous les états</option>
      <option value="critique">Critique</option>
      <option value="faible">Faible</option>
      <option value="normal">Normal</option>
      <option value="rupture">Rupture</option>
    </select>
  </div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Produit</th><th>Famille</th><th>Dépôt</th><th>Quantité</th><th>Stock min.</th><th>État</th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-archive"></i><p>Aucun article en stock</p></div></td></tr>
    <?php else: foreach($items as $s): ?>
    <tr data-etat="<?= htmlspecialchars($s['etat_stock']??'normal') ?>">
      <td class="td-mono"><?= htmlspecialchars($s['code_produit']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($s['nom_produit']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($s['nom_famille']??'—') ?></td>
      <td><?= htmlspecialchars($s['nom_depot']) ?></td>
      <td class="fw-600 <?= ($s['quantite']??0)<=0?'text-danger':(($s['quantite']??0)<($s['stock_min']??5)?'text-warning':'') ?>"><?= $s['quantite']??0 ?> <?= htmlspecialchars($s['unite_mesure']) ?></td>
      <td class="td-muted"><?= $s['stock_min']??0 ?></td>
      <td><span class="badge badge-<?= Utils::statutBadge($s['etat_stock']??'normal') ?>"><?= Utils::statutLabel($s['etat_stock']??'normal') ?></span></td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<script>
function filtrerEtat(val){
  document.querySelectorAll('#tableSearch').forEach(()=>{});
  document.querySelectorAll('tbody tr[data-etat]').forEach(tr=>{
    tr.style.display=(!val||tr.dataset.etat===val)?'':'none';
  });
}
</script>
<?php include BASE_PATH . '/common/Footer.php'; ?>
