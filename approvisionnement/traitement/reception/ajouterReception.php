<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/Reception.php';
Auth::verifier(); if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('approvisionnement/presentation/reception/listeReceptions.php');
$m=new Reception();
$ok=$m->enregistrer((int)$_POST['id_commande_achat'],Session::getId(),(int)$_POST['id_depot'],$_POST['notes']??'');
if($ok){ Session::flashSet('succes','Réception enregistrée. Stock mis à jour automatiquement.'); }
else Session::flashSet('erreur','Erreur lors de la réception.');
Utils::rediriger('approvisionnement/presentation/reception/listeReceptions.php');
