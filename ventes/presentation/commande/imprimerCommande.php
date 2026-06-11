<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/CommandeVente.php';
Auth::verifier();
$id=(int)Utils::get('id'); $m=new CommandeVente();
$c=$m->parId($id); $lignes=$m->lignes($id);
if(!$c){ die('Commande introuvable.'); }
$titre='Commande client '.$c['numero_commande'];
<?php
$appName = APP_NAME; $devise = DEVISE;
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($titre??'Document') ?></title>
<style>
*{box-sizing:border-box;margin:0;padding:0;}
body{font-family:Arial,sans-serif;font-size:12px;color:#1e293b;padding:24px;background:#fff;}
.doc-header{display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:24px;padding-bottom:16px;border-bottom:2px solid #4f46e5;}
.brand{font-size:20px;font-weight:700;color:#4f46e5;letter-spacing:-0.03em;}
.brand small{display:block;font-size:11px;color:#64748b;font-weight:400;}
.doc-meta{text-align:right;}
.doc-meta h2{font-size:16px;font-weight:700;color:#1e293b;}
.doc-meta p{font-size:11px;color:#64748b;margin-top:2px;}
.parties{display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;}
.partie{padding:12px;border:1px solid #e2e8f0;border-radius:8px;}
.partie h3{font-size:11px;text-transform:uppercase;letter-spacing:0.06em;color:#64748b;margin-bottom:6px;}
.partie p{font-size:13px;font-weight:600;color:#1e293b;}
.partie small{font-size:11px;color:#64748b;}
table{width:100%;border-collapse:collapse;margin-bottom:16px;}
thead th{background:#f1f5f9;color:#475569;font-size:11px;text-transform:uppercase;letter-spacing:0.05em;padding:8px 10px;border-bottom:1px solid #e2e8f0;text-align:left;}
tbody td{padding:8px 10px;border-bottom:1px solid #f1f5f9;font-size:12px;}
tbody tr:last-child td{border-bottom:none;}
.total-row td{font-weight:700;background:#f8fafc;border-top:2px solid #e2e8f0;}
.total-section{text-align:right;margin-top:10px;}
.total-grand{font-size:18px;font-weight:700;color:#4f46e5;}
.badge{display:inline-block;padding:2px 8px;border-radius:20px;font-size:10px;font-weight:700;}
.info-row{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:20px;}
.info-item label{display:block;font-size:10px;text-transform:uppercase;letter-spacing:0.06em;color:#94a3b8;margin-bottom:2px;}
.info-item span{font-size:12px;font-weight:600;color:#1e293b;}
.footer{margin-top:32px;padding-top:12px;border-top:1px solid #e2e8f0;text-align:center;font-size:10px;color:#94a3b8;}
.mono{font-family:monospace;color:#4338ca;}
@media print{body{padding:10px;} .no-print{display:none!important;}}
</style>
</head>
<body>
<div class="no-print" style="text-align:right;margin-bottom:16px;">
  <button onclick="window.print()" style="padding:8px 16px;background:#4f46e5;color:#fff;border:none;border-radius:6px;cursor:pointer;font-size:13px;">🖨 Imprimer / Télécharger PDF</button>
  <button onclick="window.close()" style="padding:8px 16px;background:#f1f5f9;color:#334155;border:none;border-radius:6px;cursor:pointer;font-size:13px;margin-left:8px;">✕ Fermer</button>
</div>

<div class="doc-header">
  <div class="brand"><?= htmlspecialchars($appName) ?><small>Bon de Commande Client</small></div>
  <div class="doc-meta">
    <h2 class="mono"><?= htmlspecialchars($c['numero_commande']) ?></h2>
    <p>Date : <?= Utils::formaterDate(substr($c['date_commande'],0,10)) ?></p>
    <?php if($c['date_livraison_prevue']): ?><p>Livraison prévue : <?= Utils::formaterDate($c['date_livraison_prevue']) ?></p><?php endif; ?>
    <p style="margin-top:6px;"><span class="badge" style="background:#e0e7ff;color:#3730a3;"><?= Utils::statutLabel($c['statut']) ?></span></p>
  </div>
</div>
<div class="parties">
  <div class="partie"><h3>Vendeur</h3><p><?= htmlspecialchars($appName) ?></p><small>Agent : <?= htmlspecialchars($c['prenom_agent'].' '.$c['nom_agent']) ?></small></div>
  <div class="partie"><h3>Client</h3><p><?= htmlspecialchars($c['nom_client']) ?></p><small><?= htmlspecialchars($c['tel_client']??'') ?></small></div>
</div>
<table>
  <thead><tr><th>#</th><th>Désignation</th><th>Qté</th><th>Prix unit.</th><th>Remise</th><th>TVA</th><th>Total</th></tr></thead>
  <tbody>
  <?php $i=1; foreach($lignes as $l): ?>
  <tr>
    <td><?= $i++ ?></td>
    <td><strong><?= htmlspecialchars($l['nom_produit']) ?></strong></td>
    <td><?= $l['quantite'] ?> <?= htmlspecialchars($l['unite_mesure']) ?></td>
    <td><?= number_format((float)$l['prix_unitaire'],0,',',' ') ?> <?= $devise ?></td>
    <td><?= $l['remise_ligne']??0 ?>%</td>
    <td><?= $l['tva'] ?>%</td>
    <td><strong><?= number_format((float)$l['montant_ligne'],0,',',' ') ?> <?= $devise ?></strong></td>
  </tr>
  <?php endforeach; ?>
  <tr class="total-row">
    <td colspan="6" style="text-align:right;">TOTAL TTC</td>
    <td><strong><?= number_format((float)$c['montant_total'],0,',',' ') ?> <?= $devise ?></strong></td>
  </tr>
  </tbody>
</table>
<?php if($c['notes']): ?><p style="font-size:11px;color:#64748b;"><strong>Notes :</strong> <?= htmlspecialchars($c['notes']) ?></p><?php endif; ?>
<div style="margin-top:40px;display:grid;grid-template-columns:1fr 1fr;gap:40px;">
  <div style="border-top:1px solid #94a3b8;padding-top:8px;text-align:center;font-size:11px;color:#64748b;">Signature Client</div>
  <div style="border-top:1px solid #94a3b8;padding-top:8px;text-align:center;font-size:11px;color:#64748b;">Cachet et Signature</div>
</div>
<div class="footer">
  Document généré le <?= date('d/m/Y H:i') ?> — <?= APP_NAME ?> v<?= APP_VERSION ?>
</div>
</body></html>
