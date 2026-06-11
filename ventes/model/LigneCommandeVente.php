<?php
require_once BASE_PATH . '/config.php';

class LigneCommandeVente extends Database {

    public function parCommande(int $idCommande): array {
        $res = $this->executer("
            SELECT l.*, p.nom_produit, p.code_produit, p.unite_mesure
            FROM tb_ligne_commande_vente l
            JOIN tb_produit p ON l.id_produit = p.id_produit
            WHERE l.id_commande_vente=$1
        ", [$idCommande]);
        return $res ? $this->fetchTous($res) : [];
    }
}