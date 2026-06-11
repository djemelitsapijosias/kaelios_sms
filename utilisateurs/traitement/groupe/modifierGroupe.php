<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Groupe.php';
Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('utilisateurs/presentation/groupe/listeGroupes.php');
if((new Groupe())->modifier((int)$_POST['id'],$_POST)){ Session::flashSet('succes','Groupe modifié.'); }
else Session::flashSet('erreur','Erreur.');
Utils::rediriger('utilisateurs/presentation/groupe/listeGroupes.php');
