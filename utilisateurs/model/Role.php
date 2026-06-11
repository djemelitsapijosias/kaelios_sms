<?php
require_once BASE_PATH . '/config.php';

class Role extends Database {

    public function tous(): array {
        $res = $this->executer("SELECT * FROM tb_role ORDER BY nom_role");
        return $res ? $this->fetchTous($res) : [];
    }
    public function parId(int $id): ?array {
        $res = $this->executer("SELECT * FROM tb_role WHERE id_role=$1", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }
    public function ajouter(array $data): bool {
        $res = $this->executer("
            INSERT INTO tb_role (code_role, nom_role, description)
            VALUES ($1,$2,$3)
        ", [$data['code_role'], $data['nom_role'], $data['description'] ?? '']);
        return $res !== false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_role SET code_role=$1, nom_role=$2, description=$3, actif=$4
            WHERE id_role=$5
        ", [
            $data['code_role'], $data['nom_role'],
            $data['description'] ?? '',
            $data['actif'] ? 'true' : 'false',
            $id
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_role WHERE id_role=$1", [$id]);
        return $res !== false;
    }

    public function permissionsParRole(int $idRole): array {
        $res = $this->executer("
            SELECT p.* FROM tb_permission p
            JOIN tb_role_permission rp ON p.id_permission = rp.id_permission
            WHERE rp.id_role = $1
        ", [$idRole]);
        return $res ? $this->fetchTous($res) : [];
    }

    public function affecterPermissions(int $idRole, array $idsPermissions): bool {
        $this->executer("DELETE FROM tb_role_permission WHERE id_role=$1", [$idRole]);
        foreach ($idsPermissions as $idPerm) {
            $this->executer("
                INSERT INTO tb_role_permission(id_role, id_permission) VALUES($1,$2)
            ", [$idRole, $idPerm]);
        }
        return true;
    }

    public function codeExiste(string $code, int $excludeId = 0): bool {
        $res = $this->executer("
            SELECT id_role FROM tb_role WHERE code_role=$1 AND id_role != $2
        ", [$code, $excludeId]);
        return $res && $this->nbLignes($res) > 0;
    }
}