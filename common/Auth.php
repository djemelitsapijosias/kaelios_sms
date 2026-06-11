<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/Session.php';

class Auth {

    public static function verifier(): void {
        Session::demarrer();
        if (!Session::estConnecte()) {
            header('Location: ' . BASE_URL . '/utilisateurs/presentation/auth/login.php');
            exit;
        }
    }

    public static function verifierRole(array $rolesAutorises): void {
        self::verifier();
        if (!in_array(Session::getRole(), $rolesAutorises)) {
            header('Location: ' . BASE_URL . '/utilisateurs/presentation/auth/accesRefuse.php');
            exit;
        }
    }

    public static function estAdmin(): bool {
        return in_array(Session::getRole(), ['SUPERADMIN', 'ADMIN']);
    }

    public static function estSuperAdmin(): bool {
        return Session::getRole() === 'SUPERADMIN';
    }

    public static function peutLire(string $module): bool    { return self::aPermission($module . '_LIRE'); }
    public static function peutEcrire(string $module): bool  { return self::aPermission($module . '_ECRIRE'); }
    public static function peutSupprimer(string $module): bool { return self::aPermission($module . '_SUPPRIMER'); }

    private static function aPermission(string $codePermission): bool {
        if (Session::getRole() === 'SUPERADMIN') return true;
        $permissions = Session::get('permissions', []);
        return in_array($codePermission, $permissions);
    }

    public static function chargerPermissions(array $permissions): void {
        Session::set('permissions', $permissions);
    }
}
