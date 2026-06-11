<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Utilisateur.php';
Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('utilisateurs/presentation/utilisateur/listeUtilisateurs.php');
$id=(int)$_POST['id']; $_POST['actif']=(int)$_POST['actif'];
if(!empty($_POST['nouveau_mdp'])) $_POST['mot_de_passe']=password_hash($_POST['nouveau_mdp'],PASSWORD_DEFAULT);
if((new Utilisateur())->modifier($id,$_POST)){ Session::flashSet('succes','Utilisateur modifié.'); }
else Session::flashSet('erreur','Erreur.');
Utils::rediriger('utilisateurs/presentation/utilisateur/listeUtilisateurs.php');
