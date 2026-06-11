<?php
require_once BASE_PATH . '/config.php';

class Stock extends Database {

    public function tout(): array {
        $res = $this->executer("
            SELECT s.*, p.nom_produit, p.code_produit, p.prix_achat, p.unite_mesure,
                   p.stock_min, f.nom_famille, d.nom_depot,
              CASE WHEN s.quantite<=0 THEN 'rupture'
                   WHEN s.quantite<=COALESCE(p.stock_min,5)*0.5 THEN 'critique'
                   WHEN s.quantite<=COALESCE(p.stock_min,5) THEN 'faible'
                   ELSE 'normal' END AS etat_stock
            FROM tb_stock s
            JOIN tb_produit p ON s.id_produit=p.id_produit
            JOIN tb_depot d ON s.id_depot=d.id_depot
            LEFT JOIN tb_categorie_produit c ON p.id_categorie=c.id_categorie
            LEFT JOIN tb_famille_produit f ON c.id_famille=f.id_famille
            ORDER BY p.nom_produit, d.nom_depot
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parProduit(int $idProduit): array {
        $res = $this->executer("
            SELECT s.*, d.nom_depot,
              CASE WHEN s.quantite<=0 THEN 'rupture'
                   WHEN s.quantite<=COALESCE(p.stock_min,5)*0.5 THEN 'critique'
                   WHEN s.quantite<=COALESCE(p.stock_min,5) THEN 'faible'
                   ELSE 'normal' END AS etat_stock
            FROM tb_stock s
            JOIN tb_depot d ON s.id_depot=d.id_depot
            JOIN tb_produit p ON s.id_produit=p.id_produit
            WHERE s.id_produit=\$1
        ", [$idProduit]);
        return $res ? $this->fetchTous($res) : [];
    }

    public function parDepot(int $idDepot): array {
        $res = $this->executer("
            SELECT s.*, p.nom_produit, p.code_produit, p.prix_achat, p.unite_mesure,
                   p.stock_min, f.nom_famille, d.nom_depot,
              CASE WHEN s.quantite<=0 THEN 'rupture'
                   WHEN s.quantite<=COALESCE(p.stock_min,5)*0.5 THEN 'critique'
                   WHEN s.quantite<=COALESCE(p.stock_min,5) THEN 'faible'
                   ELSE 'normal' END AS etat_stock
            FROM tb_stock s
            JOIN tb_produit p ON s.id_produit=p.id_produit
            JOIN tb_depot d ON s.id_depot=d.id_depot
            LEFT JOIN tb_categorie_produit c ON p.id_categorie=c.id_categorie
            LEFT JOIN tb_famille_produit f ON c.id_famille=f.id_famille
            WHERE s.id_depot=\$1
            ORDER BY p.nom_produit
        ", [$idDepot]);
        return $res ? $this->fetchTous($res) : [];
    }

    public function stockCritique(): array {
        $res = $this->executer("
            SELECT s.quantite, p.nom_produit, d.nom_depot,
              CASE WHEN s.quantite<=0 THEN 'rupture'
                   WHEN s.quantite<=COALESCE(p.stock_min,5)*0.5 THEN 'critique'
                   ELSE 'faible' END AS etat_stock
            FROM tb_stock s
            JOIN tb_produit p ON s.id_produit=p.id_produit
            JOIN tb_depot d ON s.id_depot=d.id_depot
            WHERE s.quantite<=COALESCE(p.stock_min,5)
            ORDER BY s.quantite ASC LIMIT 20
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function statistiques(): array {
        $res = $this->executer("
            SELECT
              COUNT(DISTINCT s.id_produit) AS total_produits,
              COALESCE(SUM(s.quantite),0) AS total_unites,
              COUNT(CASE WHEN s.quantite<=0 THEN 1 END) AS ruptures,
              COUNT(CASE WHEN s.quantite>0 AND s.quantite<=COALESCE(p.stock_min,5)*0.5 THEN 1 END) AS critiques,
              COUNT(CASE WHEN s.quantite>COALESCE(p.stock_min,5)*0.5 AND s.quantite<=COALESCE(p.stock_min,5) THEN 1 END) AS faibles,
              COUNT(CASE WHEN s.quantite>COALESCE(p.stock_min,5) THEN 1 END) AS normaux
            FROM tb_stock s
            JOIN tb_produit p ON s.id_produit=p.id_produit
        ");
        return $res ? ($this->fetchUn($res) ?: []) : [];
    }

    public function ajuster(int $idProduit, int $idDepot, int $quantite): bool {
        $res = $this->executer("
            UPDATE tb_stock SET quantite=\$1, date_maj=NOW()
            WHERE id_produit=\$2 AND id_depot=\$3
        ", [$quantite, $idProduit, $idDepot]);
        if ($this->nbLignes($res) === 0) {
            $res = $this->executer("
                INSERT INTO tb_stock (id_produit, id_depot, quantite)
                VALUES (\$1,\$2,\$3)
            ", [$idProduit, $idDepot, $quantite]);
        }
        return $res !== false;
    }
}