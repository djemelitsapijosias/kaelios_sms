<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/Fournisseur.php';
Auth::verifier(); if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('approvisionnement/presentation/fournisseur/listeFournisseurs.php');
$id=(int)$_POST['id']; $_POST['actif']=(int)$_POST['actif'];
$m=new Fournisseur();
if($m->modifier($id,$_POST)){ Session::flashSet('succes','Fournisseur modifié.'); }
else { Session::flashSet('erreur','Erreur modification.'); }
Utils::rediriger('approvisionnement/presentation/fournisseur/listeFournisseurs.php');
