<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/approvisionnement/model/FactureFournisseur.php';
Auth::verifier(); if(!Auth::peutSupprimer('APPRO')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
$id=(int)Utils::get('id');
if((new FactureFournisseur())->supprimer($id)){ Session::flashSet('succes','Facture supprimée.'); }
else Session::flashSet('erreur','Impossible.');
Utils::rediriger('approvisionnement/presentation/facture/listeFactures.php');
