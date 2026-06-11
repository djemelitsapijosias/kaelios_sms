<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/PaiementFournisseur.php';
Auth::verifier(); if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('approvisionnement/presentation/facture/listeFactures.php');
$m=new PaiementFournisseur();
$ok=$m->enregistrer((int)$_POST['id_facture_fourn'],Session::getId(),(float)$_POST['montant'],$_POST['mode_paiement'],$_POST['reference']??'',$_POST['notes']??'');
if($ok){ Session::flashSet('succes','Paiement enregistré.'); }
else Session::flashSet('erreur','Erreur.');
Utils::rediriger('approvisionnement/presentation/facture/listeFactures.php');
