<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Client.php';
$titrePage='Clients'; Auth::verifier();
$items=(new Client())->tous();
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Clients</h1><p class="page-subtitle"><?= count($items) ?> client(s)</p></div>
  <?php if(Auth::peutEcrire('VENTE')): ?>
  <a href="ajouterClient.php" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nouveau client</a>
  <?php endif; ?>
</div>
<div class="card">
  <div class="filter-bar"><div class="search-box flex-1"><i class="bi bi-search"></i>
    <input type="text" id="tableSearch" class="form-control" placeholder="Rechercher un client..."></div></div>
  <div class="table-container"><table class="data-table">
    <thead><tr><th>Code</th><th>Nom</th><th>Téléphone</th><th>Email</th><th>Catégorie</th><th>Crédit</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    <?php if(empty($items)): ?>
    <tr><td colspan="8"><div class="empty-state"><i class="bi bi-people"></i><p>Aucun client</p></div></td></tr>
    <?php else: foreach($items as $c): ?>
    <tr>
      <td class="td-mono"><?= htmlspecialchars($c['code_client']) ?></td>
      <td class="fw-600"><?= htmlspecialchars($c['nom_client']) ?></td>
      <td class="td-muted"><?= htmlspecialchars($c['telephone']??'—') ?></td>
      <td class="td-muted"><?= htmlspecialchars($c['email']??'—') ?></td>
      <td><?= htmlspecialchars($c['nom_categorie']??'—') ?></td>
      <td><?= Utils::formaterMontant((float)($c['limite_credit']??0)) ?></td>
      <td><span class="badge <?= $c['actif']?'badge-success':'badge-draft' ?>"><?= $c['actif']?'Actif':'Inactif' ?></span></td>
      <td class="td-actions">
        <a href="detailClient.php?id=<?= $c['id_client'] ?>" class="btn btn-icon view"><i class="bi bi-eye"></i></a>
        <?php if(Auth::peutEcrire('VENTE')): ?>
        <a href="modifierClient.php?id=<?= $c['id_client'] ?>" class="btn btn-icon edit"><i class="bi bi-pencil"></i></a>
        <?php endif; ?>
        <?php if(Auth::peutSupprimer('VENTE')): ?>
        <a href="<?= BASE_URL ?>/ventes/traitement/client/supprimerClient.php?id=<?= $c['id_client'] ?>" class="btn btn-icon delete btn-supprimer"><i class="bi bi-trash"></i></a>
        <?php endif; ?>
      </td>
    </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table></div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
