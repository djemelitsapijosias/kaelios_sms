<?php
require_once BASE_PATH . '/config.php';

class Permission extends Database {

    public function toutes(): array {
        $res = $this->executer("SELECT * FROM tb_permission ORDER BY module, nom_permission");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parModule(): array {
        $toutes = $this->toutes();
        $grouped = [];
        foreach ($toutes as $p) {
            $grouped[$p['module']][] = $p;
        }
        return $grouped;
    }

    public function parId(int $id): ?array {
        $res = $this->executer("SELECT * FROM tb_permission WHERE id_permission=$1", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }
}