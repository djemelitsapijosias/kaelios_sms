<?php
define('BASE_PATH', dirname(__DIR__, 3));
require_once BASE_PATH . '/config.php';
require_once BASE_PATH . '/common/Session.php';
require_once BASE_PATH . '/common/Auth.php';
require_once BASE_PATH . '/common/Utils.php';

require_once BASE_PATH . '/utilisateurs/model/Role.php';
Auth::verifier(); Auth::verifierRole(['SUPERADMIN']);
if((new Role())->supprimer((int)Utils::get('id'))){ Session::flashSet('succes','Rôle supprimé.'); }
else Session::flashSet('erreur','Impossible (utilisateurs liés ?).');
Utils::rediriger('utilisateurs/presentation/role/listeRoles.php');
