<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Utilisateur.php';
Auth::verifier();
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('utilisateurs/presentation/utilisateur/monProfil.php');
if($_POST['nouveau_mdp']!==$_POST['confirmer_mdp']){ Session::flashSet('erreur','Les mots de passe ne correspondent pas.'); Utils::rediriger('utilisateurs/presentation/utilisateur/monProfil.php'); }
$m=new Utilisateur(); $u=$m->parId(Session::getId());
if(!password_verify($_POST['mdp_actuel'],$u['mot_de_passe'])){ Session::flashSet('erreur','Mot de passe actuel incorrect.'); Utils::rediriger('utilisateurs/presentation/utilisateur/monProfil.php'); }
$newHash=password_hash($_POST['nouveau_mdp'],PASSWORD_DEFAULT);
if($m->changerMotDePasse(Session::getId(),$newHash)){ Session::flashSet('succes','Mot de passe mis à jour.'); }
else Session::flashSet('erreur','Erreur.');
Utils::rediriger('utilisateurs/presentation/utilisateur/monProfil.php');
