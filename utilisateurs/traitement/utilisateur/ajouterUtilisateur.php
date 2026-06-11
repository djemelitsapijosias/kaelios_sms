<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Utilisateur.php';
Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('utilisateurs/presentation/utilisateur/listeUtilisateurs.php');
if($_POST['mot_de_passe']!==$_POST['confirmer_mdp']){ Session::flashSet('erreur','Mots de passe différents.'); Utils::rediriger('utilisateurs/presentation/utilisateur/ajouterUtilisateur.php'); }
$m=new Utilisateur();
if($m->loginExiste($_POST['login'])){ Session::flashSet('erreur','Ce login est déjà utilisé.'); Utils::rediriger('utilisateurs/presentation/utilisateur/ajouterUtilisateur.php'); }
$_POST['mot_de_passe']=password_hash($_POST['mot_de_passe'],PASSWORD_DEFAULT);
if($m->ajouter($_POST)){ Session::flashSet('succes','Utilisateur créé.'); }
else Session::flashSet('erreur','Erreur création.');
Utils::rediriger('utilisateurs/presentation/utilisateur/listeUtilisateurs.php');
