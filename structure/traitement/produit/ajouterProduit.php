<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/structure/model/Produit.php';
Auth::verifier(); if(!Auth::peutEcrire('STOCK')) Utils::rediriger('utilisateurs/presentation/auth/accesRefuse.php');
if($_SERVER['REQUEST_METHOD']!=='POST') Utils::rediriger('structure/presentation/produit/listeProduits.php');
if((new Produit())->ajouter($_POST)){ Session::flashSet('succes','Produit créé.'); }
else Session::flashSet('erreur','Erreur (code déjà utilisé ?).');
Utils::rediriger('structure/presentation/produit/listeProduits.php');
