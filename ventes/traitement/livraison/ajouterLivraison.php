<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Livraison.php';
Auth::verifier(); if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('ventes/presentation/livraison/listeLivraisons.php');
$ok=(new Livraison())->enregistrer((int)$_POST['id_commande_vente'],Session::getId(),(int)$_POST['id_depot'],$_POST['notes']??'');
if($ok){ Session::flashSet('succes','Livraison enregistrée. Stock mis à jour.'); }
else Session::flashSet('erreur','Erreur lors de la livraison (stock insuffisant ?).');
Utils::rediriger('ventes/presentation/livraison/listeLivraisons.php');
