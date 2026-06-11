<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/CommandeAchat.php';
Auth::verifier(); if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('approvisionnement/presentation/commande/listeCommandes.php');
$m=new CommandeAchat(); $_POST['id_utilisateur']=Session::getId();
$idCmd=$m->ajouter($_POST);
if($idCmd && !empty($_POST['lignes'])){
  foreach($_POST['lignes'] as $l){ if(!empty($l['id_produit'])) $m->ajouterLigne($idCmd,$l); }
  Session::flashSet('succes','Commande créée.');
} else Session::flashSet('erreur','Erreur création.');
Utils::rediriger('approvisionnement/presentation/commande/listeCommandes.php');
