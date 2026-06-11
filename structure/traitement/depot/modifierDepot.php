<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Depot.php';
Auth::verifier(); if(!Auth::peutEcrire('STOCK')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('structure/presentation/depot/listeDepots.php');
$_POST['actif']=(int)$_POST['actif'];
if((new Depot())->modifier((int)$_POST['id'],$_POST)){ Session::flashSet('succes','Dépôt modifié.'); }
else Session::flashSet('erreur','Erreur.');
Utils::rediriger('structure/presentation/depot/listeDepots.php');
