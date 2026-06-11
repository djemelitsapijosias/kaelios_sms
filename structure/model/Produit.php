<?php
require_once BASE_PATH . '/config.php';

class Produit extends Database {

    public function tous(): array {
        $res = $this->executer("
            SELECT p.*, c.nom_categorie, f.nom_famille
            FROM tb_produit p
            JOIN tb_categorie_produit c ON p.id_categorie = c.id_categorie
            JOIN tb_famille_produit f ON c.id_famille = f.id_famille
            ORDER BY p.nom_produit
        ");
        return $res ? $this->fetchTous($res) : [];

    public function parId(int $id): ?array {
        $res = $this->executer("
            SELECT p.*, c.nom_categorie, f.nom_famille
            FROM tb_produit p
            JOIN tb_categorie_produit c ON p.id_categorie = c.id_categorie
            JOIN tb_famille_produit f ON c.id_famille = f.id_famille
            WHERE p.id_produit=$1
        ", [$id]);
        return $res ? $this->fetchUn($res) : null;

    public function actifs(): array {
        $res = $this->executer("
            SELECT p.*, c.nom_categorie
            FROM tb_produit p
            JOIN tb_categorie_produit c ON p.id_categorie = c.id_categorie
            WHERE p.actif=TRUE ORDER BY p.nom_produit
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function ajouter(array $data): bool {
        $res = $this->executer("
            INSERT INTO tb_produit
                (id_categorie, code_produit, nom_produit, description,
                 unite_mesure, prix_achat, prix_vente, tva, stock_min, stock_max)
            VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10)
        ", [
            $data['id_categorie'], $data['code_produit'],
            $data['nom_produit'],  $data['description'] ?? '',
            $data['unite_mesure'] ?? 'unité',
            $data['prix_achat'], $data['prix_vente'],
            $data['tva'] ?? 0,
            $data['stock_min'] ?? 0, $data['stock_max'] ?? 0
        ]);
        return $res !== false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_produit
            SET id_categorie=$1, code_produit=$2, nom_produit=$3, description=$4,
                unite_mesure=$5, prix_achat=$6, prix_vente=$7, tva=$8,
                stock_min=$9, stock_max=$10, actif=$11, date_modification=NOW()
            WHERE id_produit=$12
        ", [
            $data['id_categorie'], $data['code_produit'],
            $data['nom_produit'],  $data['description'] ?? '',
            $data['unite_mesure'] ?? 'unité',
            $data['prix_achat'], $data['prix_vente'],
            $data['tva'] ?? 0,
            $data['stock_min'] ?? 0, $data['stock_max'] ?? 0,
            $data['actif'] ? 'true' : 'false',
            $id
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_produit WHERE id_produit=$1", [$id]);
        return $res !== false;
    }

    public function codeExiste(string $code, int $excludeId = 0): bool {
        $res = $this->executer("
            SELECT id_produit FROM tb_produit
            WHERE code_produit=$1 AND id_produit != $2
        ", [$code, $excludeId]);
        return $res && $this->nbLignes($res) > 0;
    }
}
    public function actifs(): array {
        $res = $this->executer("
            SELECT p.*, f.nom_famille FROM tb_produit p
            LEFT JOIN tb_famille f ON p.id_famille=f.id_famille
            WHERE p.actif=true ORDER BY p.nom_produit
        ");
        return $res ? $this->fetchTous($res) : [];
    }
}
}
