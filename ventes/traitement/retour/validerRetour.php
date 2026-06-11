<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/ventes/model/Retour.php';
Auth::verifier(); if(!Auth::peutEcrire('VENTE')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$id=(int)Utils::get('id');
if((new Retour())->valider($id,Session::getId())){ Session::flashSet('succes','Retour validé. Stock mis à jour.'); }
else Session::flashSet('erreur','Erreur.');
Utils::rediriger('ventes/presentation/retour/listeRetours.php');
