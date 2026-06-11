<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/CommandeAchat.php';
Auth::verifier();
$id=(int)Utils::get('id'); $model=new CommandeAchat();
$c=$model->parId($id);
if(!$c){ Session::flashSet('erreur','Introuvable.'); Utils::rediriger('approvisionnement/presentation/commande/listeCommandes.php'); }
$lignes=$model->lignes($id);
$titrePage='Commande '.$c['numero_commande'];
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title"><?= htmlspecialchars($c['numero_commande']) ?></h1>
    <span class="badge badge-<?= Utils::statutBadge($c['statut']) ?>"><?= Utils::statutLabel($c['statut']) ?></span>
  </div>
  <div class="page-actions">
    <a href="imprimerCommande.php?id=<?= $id ?>" class="btn btn-secondary" target="_blank"><i class="bi bi-file-pdf"></i> PDF</a>
    <?php if(Auth::peutEcrire('APPRO')): ?>
      <?php if($c['statut']==='brouillon'): ?>
        <a href="modifierCommande.php?id=<?= $id ?>" class="btn btn-secondary"><i class="bi bi-pencil"></i> Modifier</a>
        <a href="<?= BASE_URL ?>/approvisionnement/traitement/commande/confirmerCommande.php?id=<?= $id ?>" class="btn btn-success"><i class="bi bi-check-circle"></i> Confirmer</a>
      <?php elseif($c['statut']==='confirmée'): ?>
        <a href="<?= BASE_URL ?>/approvisionnement/presentation/reception/ajouterReception.php?id_commande=<?= $id ?>" class="btn btn-primary"><i class="bi bi-inbox-fill"></i> Réceptionner</a>
      <?php endif; ?>
    <?php endif; ?>
    <a href="listeCommandes.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
  </div>
</div>
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px;">
  <div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-info-circle"></i> Informations</span></div>
    <div class="card-body"><div class="detail-grid">
      <div class="detail-field"><label>Fournisseur</label><span><?= htmlspecialchars($c['nom_fournisseur']) ?></span></div>
      <div class="detail-field"><label>Agent</label><span><?= htmlspecialchars($c['prenom_agent'].' '.$c['nom_agent']) ?></span></div>
      <div class="detail-field"><label>Date commande</label><span><?= Utils::formaterDate(substr($c['date_commande'],0,10)) ?></span></div>
      <div class="detail-field"><label>Livraison prévue</label><span><?= Utils::formaterDate($c['date_livraison_prevue']??'') ?></span></div>
      <?php if($c['notes']): ?><div class="detail-field" style="grid-column:span 2"><label>Notes</label><span><?= nl2br(htmlspecialchars($c['notes'])) ?></span></div><?php endif; ?>
    </div></div>
  </div>
  <div class="card"><div class="card-body" style="text-align:center;padding:28px;">
    <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px;">Total TTC</div>
    <div style="font-size:26px;font-weight:700;color:var(--brand-600);"><?= Utils::formaterMontant((float)($c['montant_total']??0)) ?></div>
  </div></div>
</div>
<div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-list-ul"></i> Lignes</span></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Produit</th><th>Qté</th><th>Prix unit.</th><th>TVA</th><th>Montant TTC</th></tr></thead>
    <tbody>
    <?php foreach($lignes as $l): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($l['code_produit']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($l['nom_produit']) ?></td>
      <td><?= $l['quantite_commandee'] ?> <?= htmlspecialchars($l['unite_mesure']) ?></td>
      <td><?= Utils::formaterMontant((float)$l['prix_unitaire']) ?></td>
      <td><?= $l['tva'] ?>%</td>
      <td class="fw-600"><?= Utils::formaterMontant((float)$l['montant_ligne']) ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
