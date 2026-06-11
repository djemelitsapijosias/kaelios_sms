<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Groupe.php';
Auth::verifier(); Auth::verifierRole(['SUPERADMIN','ADMIN']);
if((new Groupe())->supprimer((int)Utils::get('id'))){ Session::flashSet('succes','Groupe supprimé.'); }
else Session::flashSet('erreur','Impossible (membres liés ?).');
Utils::rediriger('utilisateurs/presentation/groupe/listeGroupes.php');
