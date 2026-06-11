<?php
require_once BASE_PATH . '/config.php';

class CategorieProduit extends Database {

    public function toutes(): array {
        $res = $this->executer("
            SELECT c.*, f.nom_famille
            FROM tb_categorie_produit c
            JOIN tb_famille_produit f ON c.id_famille = f.id_famille
            ORDER BY f.nom_famille, c.nom_categorie
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parId(int $id): ?array {
        $res = $this->executer("
            SELECT c.*, f.nom_famille
            FROM tb_categorie_produit c
            JOIN tb_famille_produit f ON c.id_famille = f.id_famille
            WHERE c.id_categorie=$1
        ", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function parFamille(int $idFamille): array {
        $res = $this->executer("
            SELECT * FROM tb_categorie_produit
            WHERE id_famille=$1 AND actif=TRUE ORDER BY nom_categorie
        ", [$idFamille]);
        return $res ? $this->fetchTous($res) : [];
    }

    public function ajouter(array $data): bool {
        $res = $this->executer("
            INSERT INTO tb_categorie_produit (id_famille, code_categorie, nom_categorie, description)
            VALUES ($1,$2,$3,$4)
        ", [
            $data['id_famille'], $data['code_categorie'],
            $data['nom_categorie'], $data['description'] ?? ''
        ]);
        return $res !== false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_categorie_produit
            SET id_famille=$1, code_categorie=$2, nom_categorie=$3,
                description=$4, actif=$5, date_modification=NOW()
            WHERE id_categorie=$6
        ", [
            $data['id_famille'], $data['code_categorie'],
            $data['nom_categorie'], $data['description'] ?? '',
            $data['actif'] ? 'true' : 'false',
            $id
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_categorie_produit WHERE id_categorie=$1", [$id]);
        return $res !== false;
    }

    public function codeExiste(string $code, int $excludeId = 0): bool {
        $res = $this->executer("
            SELECT id_categorie FROM tb_categorie_produit
            WHERE code_categorie=$1 AND id_categorie != $2
        ", [$code, $excludeId]);
        return $res && $this->nbLignes($res) > 0;
    }
}