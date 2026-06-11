<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/Fournisseur.php';
Auth::verifier(); if(!Auth::peutSupprimer('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$id=(int)Utils::get('id');
if((new Fournisseur())->supprimer($id)){ Session::flashSet('succes','Fournisseur supprimé.'); }
else { Session::flashSet('erreur','Impossible de supprimer (commandes liées ?).'); }
Utils::rediriger('approvisionnement/presentation/fournisseur/listeFournisseurs.php');
