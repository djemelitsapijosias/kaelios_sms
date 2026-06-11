<?php
require_once BASE_PATH . '/config.php';

class LigneCommandeAchat extends Database {

    public function parCommande(int $idCommande): array {
        $res = $this->executer("
            SELECT l.*, p.nom_produit, p.code_produit, p.unite_mesure
            FROM tb_ligne_commande_achat l
            JOIN tb_produit p ON l.id_produit = p.id_produit
            WHERE l.id_commande_achat=$1
        ", [$idCommande]);
        return $res ? $this->fetchTous($res) : [];
    }

    public function ajouter(int $idCommande, array $ligne): bool {
        $res = $this->executer("
            INSERT INTO tb_ligne_commande_achat
                (id_commande_achat, id_produit, quantite_commandee, prix_unitaire, tva)
            VALUES ($1,$2,$3,$4,$5)
        ", [
            $idCommande, $ligne['id_produit'],
            $ligne['quantite'], $ligne['prix_unitaire'],
            $ligne['tva'] ?? 0
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_ligne_commande_achat WHERE id_ligne=$1", [$id]);
        return $res !== false;
    }
}