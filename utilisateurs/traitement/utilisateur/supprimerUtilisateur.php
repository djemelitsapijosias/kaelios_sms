<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Utilisateur.php';
Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
$id=(int)Utils::get('id');
if($id===Session::getId()){ Session::flashSet('erreur','Vous ne pouvez pas vous supprimer vous-même.'); Utils::rediriger('utilisateurs/presentation/utilisateur/listeUtilisateurs.php'); }
if((new Utilisateur())->supprimer($id)){ Session::flashSet('succes','Utilisateur supprimé.'); }
else Session::flashSet('erreur','Impossible.');
Utils::rediriger('utilisateurs/presentation/utilisateur/listeUtilisateurs.php');
