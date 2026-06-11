<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Utils.php';
require_once BASE_PATH . '/utilisateurs/model/Utilisateur.php';

Session::demarrer();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Utils::rediriger('utilisateurs/presentation/auth/login.php');
}

$login = trim(Utils::post('login'));
$mdp   = Utils::post('mot_de_passe');

if (empty($login) || empty($mdp)) {
    Session::flashSet('erreur', 'Veuillez remplir tous les champs.');
    Utils::rediriger('utilisateurs/presentation/auth/login.php');
}

$model = new Utilisateur();
$user  = $model->verifierMotDePasse($login, $mdp);

if (!$user) {
    Session::flashSet('erreur', 'Identifiant ou mot de passe incorrect.');
    Utils::rediriger('utilisateurs/presentation/auth/login.php');
}

Session::connecter($user);
$perms = $model->permissions((int)$user['id_utilisateur']);
require_once BASE_PATH . '/common/Auth.php';
Auth::chargerPermissions($perms);

Utils::rediriger('index.php');
