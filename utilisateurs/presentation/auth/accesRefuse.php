<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
Auth::verifier();
$titrePage = "Accès refusé";
include BASE_PATH . '/common/Header.php';
include BASE_PATH . '/common/Menu.php';
?>
<div style="display:flex;align-items:center;justify-content:center;min-height:400px;">
  <div style="text-align:center;max-width:400px;">
    <div style="font-size:64px;color:var(--text-muted);margin-bottom:16px;"><i class="bi bi-shield-x"></i></div>
    <h2 style="font-size:22px;font-weight:700;color:var(--text-primary);margin-bottom:8px;">Accès refusé</h2>
    <p style="color:var(--text-secondary);margin-bottom:24px;">Vous n'avez pas les permissions nécessaires pour accéder à cette section.</p>
    <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary"><i class="bi bi-house"></i> Retour au tableau de bord</a>
  </div>
</div>
<?php include BASE_PATH . '/common/Footer.php'; ?>
