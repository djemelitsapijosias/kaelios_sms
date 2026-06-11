<?php

class Session {

    public static function demarrer(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function estConnecte(): bool {
        return isset($_SESSION['id_utilisateur']) && !empty($_SESSION['id_utilisateur']);
    }

    public static function connecter(array $utilisateur): void {
        session_regenerate_id(true);
        $_SESSION['id_utilisateur']    = $utilisateur['id_utilisateur'];
        $_SESSION['login']             = $utilisateur['login'];
        $_SESSION['nom']               = $utilisateur['nom'];
        $_SESSION['prenom']            = $utilisateur['prenom'];
        $_SESSION['role']              = $utilisateur['code_role'];
        $_SESSION['groupe']            = $utilisateur['code_groupe'];
        $_SESSION['derniere_activite'] = time();
    }

    public static function deconnecter(): void {
        session_unset();
        session_destroy();
    }

    public static function getId(): ?int     { return isset($_SESSION['id_utilisateur']) ? (int)$_SESSION['id_utilisateur'] : null; }
    public static function getLogin(): ?string { return $_SESSION['login'] ?? null; }
    public static function getRole(): ?string  { return $_SESSION['role'] ?? null; }
    public static function getGroupe(): ?string{ return $_SESSION['groupe'] ?? null; }

    public static function getNomComplet(): string {
        return trim(($_SESSION['prenom'] ?? '') . ' ' . ($_SESSION['nom'] ?? ''));
    }

    public static function getInitiales(): string {
        $p = $_SESSION['prenom'] ?? '';
        $n = $_SESSION['nom'] ?? '';
        return strtoupper(mb_substr($p, 0, 1) . mb_substr($n, 0, 1));
    }

    public static function set(string $cle, mixed $valeur): void { $_SESSION[$cle] = $valeur; }
    public static function get(string $cle, mixed $defaut = null): mixed { return $_SESSION[$cle] ?? $defaut; }
    public static function supprimer(string $cle): void { unset($_SESSION[$cle]); }

    public static function flashSet(string $cle, string $message): void {
        $_SESSION['flash'][$cle] = $message;
    }

    public static function flashGet(string $cle): ?string {
        $msg = $_SESSION['flash'][$cle] ?? null;
        unset($_SESSION['flash'][$cle]);
        return $msg;
    }
}
