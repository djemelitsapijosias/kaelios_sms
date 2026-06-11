<?php

if (!defined('BASE_PATH')) {
    // Charger le fichier .env manuellement
$envFile = __DIR__ . '/.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if (strpos(trim($line), '#') === 0) continue; // ignorer les commentaires
        [$key, $val] = explode('=', $line, 2);
        putenv(trim($key) . '=' . trim($val));
    }
}
    define('BASE_PATH', __DIR__);
}

if (!defined('BASE_URL')) {
    define('BASE_URL', '/' . basename(BASE_PATH));
}

// ─── Database credentials ───────────────────────────────────────────────────
// Prefer environment variables; fall back to defaults for local dev
define('DB_HOST',     getenv('DB_HOST')     ?: 'localhost');
define('DB_PORT',     getenv('DB_PORT')     ?: '5432');
define('DB_NAME',     getenv('DB_NAME')     ?: 'gestion_stock');
define('DB_USER',     getenv('DB_USER')     ?: 'gestion_stock_user');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: 'MotDePasseFort2024!');

define('XML_PATH',    BASE_PATH . '/backup_xml');
define('APP_NAME',    'Kaelios SMS');
define('APP_VERSION', '2.0');
define('DEVISE',      'FCFA');

// ─── Database base class ─────────────────────────────────────────────────────
class Database {
    protected $conn;

    public function __construct() {
        $this->conn = pg_connect(
            "host="     . DB_HOST     .
            " port="    . DB_PORT     .
            " dbname="  . DB_NAME     .
            " user="    . DB_USER     .
            " password=". DB_PASSWORD
        );

        if (!$this->conn) {
            die(json_encode(['succes' => false, 'message' => 'Erreur de connexion à la base de données.']));
        }

        pg_query($this->conn, "SET client_encoding TO 'UTF8'");
    }

    protected function executer(string $sql, array $params = []): mixed {
        if (empty($params)) {
            $res = pg_query($this->conn, $sql);
        } else {
            $res = pg_query_params($this->conn, $sql, $params);
        }

        if (!$res) {
            error_log('SQL Error: ' . pg_last_error($this->conn) . ' | Query: ' . $sql);
            return false;
        }
        return $res;
    }

    protected function fetchTous($result): array {
        $rows = [];
        while ($row = pg_fetch_assoc($result)) {
            $rows[] = $row;
        }
        return $rows;
    }

    protected function fetchUn($result): ?array {
        $row = pg_fetch_assoc($result);
        return $row ?: null;
    }

    protected function nbLignes($result): int {
        return pg_num_rows($result);
    }

    protected function echapper(string $val): string {
        return pg_escape_string($this->conn, $val);
    }

    public function deconnecter(): void {
        if ($this->conn) pg_close($this->conn);
    }
}
