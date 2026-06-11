<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/EntreeStock.php';
Auth::verifier(); if(!Auth::peutEcrire('STOCK')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('structure/presentation/stock/listeStock.php');
$data=$_POST; $data['id_utilisateur']=Session::getId();
if($data['type_mouvement']==='ajustement_neg') $data['quantite']=-(int)$data['quantite'];
if((new EntreeStock())->enregistrer($data)){ Session::flashSet('succes','Entrée en stock enregistrée.'); }
else Session::flashSet('erreur','Erreur lors de l'enregistrement.');
Utils::rediriger('structure/presentation/stock/listeStock.php');
