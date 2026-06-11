<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Famille.php';
Auth::verifier(); if(!Auth::peutSupprimer('STOCK')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if((new Famille())->supprimer((int)Utils::get('id'))){ Session::flashSet('succes','Famille supprimée.'); }
else Session::flashSet('erreur','Impossible (produits liés ?).');
Utils::rediriger('structure/presentation/famille/listeFamilles.php');
