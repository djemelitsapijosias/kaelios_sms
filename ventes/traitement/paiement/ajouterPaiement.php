<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Paiement.php';
Auth::verifier(); if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('ventes/presentation/paiement/listePaiements.php');
$m=new Paiement();
$ok=$m->enregistrer((int)$_POST['id_facture_client'],Session::getId(),(float)$_POST['montant'],$_POST['mode_paiement'],$_POST['reference']??'',$_POST['notes']??'');
if($ok){ Session::flashSet('succes','Paiement enregistré.'); }
else Session::flashSet('erreur','Erreur lors de l'enregistrement.');
Utils::rediriger('ventes/presentation/facture/listeFactures.php');
