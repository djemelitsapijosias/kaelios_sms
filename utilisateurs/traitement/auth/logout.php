<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
Session::demarrer();
Session::deconnecter();
header('Location: ' . BASE_URL . '/utilisateurs/presentation/auth/login.php');
exit;
