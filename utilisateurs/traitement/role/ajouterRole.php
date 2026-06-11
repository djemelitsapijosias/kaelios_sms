<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Role.php';
Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('utilisateurs/presentation/role/listeRoles.php');
$m=new Role(); $_POST['code_role']=strtoupper($_POST['code_role']);
$idRole=$m->ajouter($_POST);
if($idRole && !empty($_POST['permissions'])){ $m->setPermissions($idRole,$_POST['permissions']); }
if($idRole){ Session::flashSet('succes','Rôle créé.'); }
else Session::flashSet('erreur','Erreur (code déjà utilisé ?).');
Utils::rediriger('utilisateurs/presentation/role/listeRoles.php');
