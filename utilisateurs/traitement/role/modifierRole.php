<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Role.php';
Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('utilisateurs/presentation/role/listeRoles.php');
$id=(int)$_POST['id']; $m=new Role();
if($m->modifier($id,$_POST)){
  $m->setPermissions($id,$_POST['permissions']??[]);
  Session::flashSet('succes','Rôle modifié.');
} else Session::flashSet('erreur','Erreur.');
Utils::rediriger('utilisateurs/presentation/role/listeRoles.php');
