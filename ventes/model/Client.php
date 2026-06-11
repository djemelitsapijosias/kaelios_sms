<?php
require_once BASE_PATH . '/config.php';

class Client extends Database {

    public function tous(): array {
        $res = $this->executer("
            SELECT c.*, cc.nom_categorie
            FROM tb_client c
            LEFT JOIN tb_categorie_client cc ON c.id_categorie_client = cc.id_categorie_client
            ORDER BY c.nom_client
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function actifs(): array {
        $res = $this->executer("
            SELECT c.*, cc.nom_categorie
            FROM tb_client c
            LEFT JOIN tb_categorie_client cc ON c.id_categorie_client = cc.id_categorie_client
            WHERE c.actif=TRUE ORDER BY c.nom_client
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parId(int $id): ?array {
        $res = $this->executer("
            SELECT c.*, cc.nom_categorie
            FROM tb_client c
            LEFT JOIN tb_categorie_client cc ON c.id_categorie_client = cc.id_categorie_client
            WHERE c.id_client=$1
        ", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function ajouter(array $data): bool {
        $res = $this->executer("
            INSERT INTO tb_client
                (id_categorie_client, code_client, nom_client, adresse,
                 telephone, email, contact, limite_credit)
            VALUES ($1,$2,$3,$4,$5,$6,$7,$8)
        ", [
            $data['id_categorie_client'] ?: null,
            $data['code_client'], $data['nom_client'],
            $data['adresse'] ?? '', $data['telephone'] ?? '',
            $data['email'] ?? '', $data['contact'] ?? '',
            $data['limite_credit'] ?? 0
        ]);
        return $res !== false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_client
            SET id_categorie_client=$1, code_client=$2, nom_client=$3,
                adresse=$4, telephone=$5, email=$6, contact=$7,
                limite_credit=$8, actif=$9, date_modification=NOW()
            WHERE id_client=$10
        ", [
            $data['id_categorie_client'] ?: null,
            $data['code_client'], $data['nom_client'],
            $data['adresse'] ?? '', $data['telephone'] ?? '',
            $data['email'] ?? '', $data['contact'] ?? '',
            $data['limite_credit'] ?? 0,
            $data['actif'] ? 'true' : 'false',
            $id
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_client WHERE id_client=$1", [$id]);
        return $res !== false;
    }

    public function codeExiste(string $code, int $excludeId = 0): bool {
        $res = $this->executer("
            SELECT id_client FROM tb_client
            WHERE code_client=$1 AND id_client != $2
        ", [$code, $excludeId]);
        return $res && $this->nbLignes($res) > 0;
    }
}

