<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/Fournisseur.php';
Auth::verifier(); if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('approvisionnement/presentation/fournisseur/listeFournisseurs.php');
$m=new Fournisseur();
if($m->codeExiste($_POST['code_fournisseur'])){ Session::flashSet('erreur','Code déjà utilisé.'); Utils::rediriger('approvisionnement/presentation/fournisseur/ajouterFournisseur.php'); }
if($m->ajouter($_POST)){ Session::flashSet('succes','Fournisseur créé.'); }
else { Session::flashSet('erreur','Erreur création.'); }
Utils::rediriger('approvisionnement/presentation/fournisseur/listeFournisseurs.php');
