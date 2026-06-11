<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Utilisateur.php';
$titrePage = 'Mon profil'; Auth::verifier();
$u = (new Utilisateur())->parId(Session::getId());
include BASE_PATH . '/common/Header.php'; include BASE_PATH . '/common/Menu.php';
?>
<div class="page-header"><div><h1 class="page-title">Mon profil</h1></div></div>
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;max-width:900px;">
  <div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-person-circle"></i> Informations</span></div>
    <div class="card-body"><div class="detail-grid">
      <div class="detail-field"><label>Login</label><span class="td-mono"><?= htmlspecialchars($u['login']) ?></span></div>
      <div class="detail-field"><label>Nom complet</label><span><?= htmlspecialchars($u['prenom'].' '.$u['nom']) ?></span></div>
      <div class="detail-field"><label>Email</label><span><?= htmlspecialchars($u['email']??'—') ?></span></div>
      <div class="detail-field"><label>Rôle</label><span><span class="badge badge-brand"><?= htmlspecialchars($u['code_role']??'—') ?></span></span></div>
    </div></div>
  </div>
  <div class="card"><div class="card-header"><span class="card-title"><i class="bi bi-lock-fill"></i> Changer le mot de passe</span></div>
    <div class="card-body">
    <form method="POST" action="<?= BASE_URL ?>/utilisateurs/traitement/utilisateur/changerMdp.php">
      <div style="margin-bottom:14px;"><label class="form-label">Mot de passe actuel *</label><input type="password" name="mdp_actuel" class="form-control" required></div>
      <div style="margin-bottom:14px;"><label class="form-label">Nouveau mot de passe *</label><input type="password" name="nouveau_mdp" class="form-control" required minlength="6"></div>
      <div style="margin-bottom:14px;"><label class="form-label">Confirmer *</label><input type="password" name="confirmer_mdp" class="form-control" required minlength="6"></div>
      <button type="submit" class="btn btn-primary" style="width:100%;"><i class="bi bi-shield-check"></i> Changer le mot de passe</button>
    </form>
    </div>
  </div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
