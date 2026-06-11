<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Retour.php';
Auth::verifier(); if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('ventes/presentation/retour/listeRetours.php');
$m=new Retour(); $_POST['id_utilisateur']=Session::getId();
$idRet=$m->ajouter($_POST);
if($idRet && !empty($_POST['produits'])){
  foreach($_POST['produits'] as $p){ if(!empty($p['id_produit'])) $m->ajouterLigne($idRet,(int)$p['id_produit'],(int)$p['quantite']); }
  Session::flashSet('succes','Retour enregistré.');
} else Session::flashSet('erreur','Erreur.');
Utils::rediriger('ventes/presentation/retour/listeRetours.php');
