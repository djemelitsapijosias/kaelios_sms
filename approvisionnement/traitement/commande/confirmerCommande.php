<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/CommandeAchat.php';
Auth::verifier(); if(!Auth::peutEcrire('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$id=(int)Utils::get('id');
if((new CommandeAchat())->changerStatut($id,'confirmée')){ Session::flashSet('succes','Commande confirmée.'); }
else Session::flashSet('erreur','Erreur.');
Utils::rediriger('approvisionnement/presentation/commande/listeCommandes.php');
