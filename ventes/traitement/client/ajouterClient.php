<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Client.php';
Auth::verifier(); if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('ventes/presentation/client/listeClients.php');
$m=new Client();
if($m->codeExiste($_POST['code_client'])){ Session::flashSet('erreur','Code déjà utilisé.'); Utils::rediriger('ventes/presentation/client/ajouterClient.php'); }
if($m->ajouter($_POST)){ Session::flashSet('succes','Client créé.'); }
else Session::flashSet('erreur','Erreur.');
Utils::rediriger('ventes/presentation/client/listeClients.php');
