<?php
require_once BASE_PATH . '/config.php';

class FamilleProduit extends Database {

    public function toutes(): array {
        $res = $this->executer("SELECT * FROM tb_famille_produit ORDER BY nom_famille");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parId(int $id): ?array {
        $res = $this->executer("SELECT * FROM tb_famille_produit WHERE id_famille=$1", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function ajouter(array $data): bool {
        $res = $this->executer("
            INSERT INTO tb_famille_produit (code_famille, nom_famille, description)
            VALUES ($1,$2,$3)
        ", [$data['code_famille'], $data['nom_famille'], $data['description'] ?? '']);
        return $res !== false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_famille_produit
            SET code_famille=$1, nom_famille=$2, description=$3, actif=$4, date_modification=NOW()
            WHERE id_famille=$5
        ", [
            $data['code_famille'], $data['nom_famille'],
            $data['description'] ?? '',
            $data['actif'] ? 'true' : 'false',
            $id
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_famille_produit WHERE id_famille=$1", [$id]);
        return $res !== false;
    }

    public function codeExiste(string $code, int $excludeId = 0): bool {
        $res = $this->executer("
            SELECT id_famille FROM tb_famille_produit
            WHERE code_famille=$1 AND id_famille != $2
        ", [$code, $excludeId]);
        return $res && $this->nbLignes($res) > 0;
    }
}