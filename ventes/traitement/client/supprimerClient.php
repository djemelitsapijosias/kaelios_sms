<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Client.php';
Auth::verifier(); if(!Auth::peutSupprimer('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$id=(int)Utils::get('id');
if((new Client())->supprimer($id)){ Session::flashSet('succes','Client supprimé.'); }
else Session::flashSet('erreur','Impossible (commandes liées ?).');
Utils::rediriger('ventes/presentation/client/listeClients.php');
