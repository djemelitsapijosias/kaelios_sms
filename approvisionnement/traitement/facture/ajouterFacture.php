<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/FactureFournisseur.php';
Auth::verifier(); if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('approvisionnement/presentation/facture/listeFactures.php');
$_POST['id_utilisateur']=Session::getId();
if((new FactureFournisseur())->ajouter($_POST)){ Session::flashSet('succes','Facture enregistrée.'); }
else Session::flashSet('erreur','Erreur.');
Utils::rediriger('approvisionnement/presentation/facture/listeFactures.php');
