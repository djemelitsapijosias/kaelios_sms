<?php
require_once BASE_PATH . '/config.php';

class Fournisseur extends Database {

    public function tous(): array {
        $res = $this->executer("SELECT * FROM tb_fournisseur ORDER BY nom_fournisseur");
        return $res ? $this->fetchTous($res) : [];
    }

    public function actifs(): array {
        $res = $this->executer("SELECT * FROM tb_fournisseur WHERE actif=TRUE ORDER BY nom_fournisseur");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parId(int $id): ?array {
        $res = $this->executer("SELECT * FROM tb_fournisseur WHERE id_fournisseur=$1", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function ajouter(array $data): bool {
        $res = $this->executer("
            INSERT INTO tb_fournisseur
                (code_fournisseur, nom_fournisseur, adresse, telephone, email, contact, conditions_paiement)
            VALUES ($1,$2,$3,$4,$5,$6,$7)
        ", [
            $data['code_fournisseur'], $data['nom_fournisseur'],
            $data['adresse'] ?? '', $data['telephone'] ?? '',
            $data['email'] ?? '', $data['contact'] ?? '',
            $data['conditions_paiement'] ?? ''
        ]);
        return $res !== false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_fournisseur
            SET code_fournisseur=$1, nom_fournisseur=$2, adresse=$3,
                telephone=$4, email=$5, contact=$6,
                conditions_paiement=$7, actif=$8, date_modification=NOW()
            WHERE id_fournisseur=$9
        ", [
            $data['code_fournisseur'], $data['nom_fournisseur'],
            $data['adresse'] ?? '', $data['telephone'] ?? '',
            $data['email'] ?? '', $data['contact'] ?? '',
            $data['conditions_paiement'] ?? '',
            $data['actif'] ? 'true' : 'false',
            $id
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_fournisseur WHERE id_fournisseur=$1", [$id]);
        return $res !== false;
    }

    public function codeExiste(string $code, int $excludeId = 0): bool {
        $res = $this->executer("
            SELECT id_fournisseur FROM tb_fournisseur
            WHERE code_fournisseur=$1 AND id_fournisseur != $2
        ", [$code, $excludeId]);
        return $res && $this->nbLignes($res) > 0;
    }
}

