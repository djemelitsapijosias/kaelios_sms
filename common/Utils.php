<?php
require_once __DIR__ . '/../config.php';

class Utils {

    public static function rediriger(string $url): void {
        header('Location: ' . BASE_URL . '/' . ltrim($url, '/'));
        exit;
    }

    public static function nettoyerEntree(string $valeur): string {
        return htmlspecialchars(strip_tags(trim($valeur)), ENT_QUOTES, 'UTF-8');
    }

    public static function nettoyerTableau(array $data): array {
        return array_map([self::class, 'nettoyerEntree'], $data);
    }

    public static function formaterDate(string $date, string $format = 'd/m/Y'): string {
        if (empty($date)) return '—';
        $d = DateTime::createFromFormat('Y-m-d', substr($date, 0, 10));
        return $d ? $d->format($format) : $date;
    }

    public static function formaterMontant(float $montant, string $devise = DEVISE): string {
        return number_format($montant, 0, ',', ' ') . ' ' . $devise;
    }

    public static function genererReference(string $prefixe): string {
        return strtoupper($prefixe) . '-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
    }

    public static function estPostRequest(): bool {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    public static function post(string $cle, mixed $defaut = ''): mixed {
        return $_POST[$cle] ?? $defaut;
    }

    public static function get(string $cle, mixed $defaut = ''): mixed {
        return $_GET[$cle] ?? $defaut;
    }

    public static function jsonReponse(bool $succes, string $message, array $data = []): void {
        header('Content-Type: application/json');
        echo json_encode(['succes' => $succes, 'message' => $message, 'data' => $data]);
        exit;
    }

    public static function statutBadge(string $statut): string {
        $map = [
            'brouillon'   => 'badge-draft',
            'confirmée'   => 'badge-info',
            'reçue'       => 'badge-success',
            'annulée'     => 'badge-danger',
            'livrée'      => 'badge-success',
            'partielle'   => 'badge-warning',
            'payée'       => 'badge-success',
            'impayée'     => 'badge-danger',
            'partiel'     => 'badge-warning',
            'validé'      => 'badge-success',
            'en_attente'  => 'badge-warning',
            'normal'      => 'badge-success',
            'faible'      => 'badge-warning',
            'critique'    => 'badge-danger',
            'rupture'     => 'badge-rupture',
        ];
        return $map[$statut] ?? 'badge-draft';
    }

    public static function statutLabel(string $statut): string {
        $map = [
            'brouillon'   => 'Brouillon',
            'confirmée'   => 'Confirmée',
            'reçue'       => 'Reçue',
            'annulée'     => 'Annulée',
            'livrée'      => 'Livrée',
            'partielle'   => 'Partielle',
            'payée'       => 'Payée',
            'impayée'     => 'Impayée',
            'partiel'     => 'Partiel',
            'validé'      => 'Validé',
            'en_attente'  => 'En attente',
            'normal'      => 'Normal',
            'faible'      => 'Faible',
            'critique'    => 'Critique',
            'rupture'     => 'Rupture',
        ];
        return $map[$statut] ?? ucfirst($statut);
    }
}
