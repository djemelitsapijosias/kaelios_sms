<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
Session::demarrer();
if (Session::estConnecte()) { header('Location: ' . BASE_URL . '/index.php'); exit; }
$erreur = Session::flashGet('erreur');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Connexion — Kaelios SMS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= BASE_URL ?>/common/theme.css">
</head>
<body class="login-body">

<div class="login-left">
  <div class="login-logo">
    <div class="login-logo-icon"><i class="bi bi-boxes"></i></div>
    <div class="login-logo-text">
      <span class="app-name">Kaelios SMS</span>
      <span class="app-sub">Système de Gestion de Stock</span>
    </div>
  </div>

  <div class="login-hero">
    <h1>Pilotez vos stocks, ventes et achats en un seul espace.</h1>
    <p>Une interface claire, rapide et ergonomique pour gérer votre activité au quotidien sans perdre le fil.</p>
  </div>

  <div class="login-features">
    <div class="login-feature">
      <div class="login-feature-icon"><i class="bi bi-graph-up-arrow"></i></div>
      <span>Suivi en temps réel des stocks et alertes de rupture</span>
    </div>
    <div class="login-feature">
      <div class="login-feature-icon"><i class="bi bi-receipt"></i></div>
      <span>Gestion complète des achats, ventes et factures</span>
    </div>
    <div class="login-feature">
      <div class="login-feature-icon"><i class="bi bi-shield-check"></i></div>
      <span>Contrôle d'accès granulaire par rôle et module</span>
    </div>
    <div class="login-feature">
      <div class="login-feature-icon"><i class="bi bi-printer"></i></div>
      <span>Génération PDF des bons, factures et rapports</span>
    </div>
  </div>
</div>

<div class="login-right">
  <div class="login-form-wrap">
    <h2 class="login-form-title">Connexion</h2>
    <p class="login-form-sub">Accédez à votre espace de gestion</p>

    <?php if ($erreur): ?>
    <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/utilisateurs/traitement/auth/login.php">
      <div style="margin-bottom:16px;">
        <label class="form-label">Identifiant</label>
        <div class="input-group">
          <span class="input-addon"><i class="bi bi-person"></i></span>
          <input type="text" name="login" class="form-control" placeholder="Votre identifiant" required autofocus autocomplete="username">
        </div>
      </div>
      <div style="margin-bottom:24px;">
        <label class="form-label">Mot de passe</label>
        <div class="input-group">
          <span class="input-addon"><i class="bi bi-lock"></i></span>
          <input type="password" name="mot_de_passe" id="mdp" class="form-control" placeholder="••••••••" required autocomplete="current-password">
          <button type="button" onclick="toggleMdp()" style="padding:8px 12px;background:var(--gray-100);border:1px solid var(--border-2);border-left:none;border-radius:0 var(--radius-md) var(--radius-md) 0;cursor:pointer;color:var(--text-muted);">
            <i class="bi bi-eye" id="eyeIcon"></i>
          </button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">
        <i class="bi bi-box-arrow-in-right"></i> Se connecter
      </button>
    </form>

    <p style="text-align:center;margin-top:20px;font-size:12px;color:var(--text-muted);">
      Kaelios SMS v2.0 &copy; <?= date('Y') ?>
    </p>
  </div>
</div>

<script>
function toggleMdp(){
  const i = document.getElementById('mdp');
  const e = document.getElementById('eyeIcon');
  i.type = i.type === 'password' ? 'text' : 'password';
  e.className = i.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
</script>
</body>
</html>
