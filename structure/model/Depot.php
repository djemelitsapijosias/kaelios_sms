<?php
require_once BASE_PATH . '/config.php';

class Depot extends Database {

    public function tous(): array {
        $res = $this->executer("SELECT * FROM tb_depot ORDER BY nom_depot");
        return $res ? $this->fetchTous($res) : [];

    public function actifs(): array {
        $res = $this->executer("SELECT * FROM tb_depot WHERE actif=TRUE ORDER BY nom_depot");
        return $res ? $this->fetchTous($res) : [];

    public function parId(int $id): ?array {
        $res = $this->executer("SELECT * FROM tb_depot WHERE id_depot=$1", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function ajouter(array $data): bool {
        $res = $this->executer("
            INSERT INTO tb_depot (code_depot, nom_depot, adresse, responsable)
            VALUES ($1,$2,$3,$4)
        ", [
            $data['code_depot'], $data['nom_depot'],
            $data['adresse'] ?? '', $data['responsable'] ?? ''
        ]);
        return $res !== false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_depot
            SET code_depot=$1, nom_depot=$2, adresse=$3, responsable=$4, actif=$5, date_modification=NOW()
            WHERE id_depot=$6
        ", [
            $data['code_depot'], $data['nom_depot'],
            $data['adresse'] ?? '', $data['responsable'] ?? '',
            $data['actif'] ? 'true' : 'false',
            $id
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_depot WHERE id_depot=$1", [$id]);
        return $res !== false;
    }

    public function codeExiste(string $code, int $excludeId = 0): bool {
        $res = $this->executer("
            SELECT id_depot FROM tb_depot WHERE code_depot=$1 AND id_depot != $2
        ", [$code, $excludeId]);
        return $res && $this->nbLignes($res) > 0;
    }
}
    public function actifs(): array {
        $res = $this->executer("SELECT * FROM tb_depot WHERE actif=true ORDER BY nom_depot");
        return $res ? $this->fetchTous($res) : [];
    }
}
}
