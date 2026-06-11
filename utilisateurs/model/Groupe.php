<?php
require_once BASE_PATH . '/config.php';

class Groupe extends Database {

    public function tous(): array {
        $res = $this->executer("SELECT * FROM tb_groupe ORDER BY nom_groupe");
        return $res ? $this->fetchTous($res) : [];
    }
    public function parId(int $id): ?array {
        $res = $this->executer("SELECT * FROM tb_groupe WHERE id_groupe=$1", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }
    public function ajouter(array $data): bool {
        $res = $this->executer("
            INSERT INTO tb_groupe (code_groupe, nom_groupe, description)
            VALUES ($1,$2,$3)
        ", [$data['code_groupe'], $data['nom_groupe'], $data['description'] ?? '']);
        return $res !== false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_groupe SET code_groupe=$1, nom_groupe=$2, description=$3, actif=$4
            WHERE id_groupe=$5
        ", [
            $data['code_groupe'], $data['nom_groupe'],
            $data['description'] ?? '',
            $data['actif'] ? 'true' : 'false',
            $id
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_groupe WHERE id_groupe=$1", [$id]);
        return $res !== false;
    }

    public function codeExiste(string $code, int $excludeId = 0): bool {
        $res = $this->executer("
            SELECT id_groupe FROM tb_groupe WHERE code_groupe=$1 AND id_groupe != $2
        ", [$code, $excludeId]);
        return $res && $this->nbLignes($res) > 0;
    }
}
