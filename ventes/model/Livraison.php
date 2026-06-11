<?php
require_once BASE_PATH . '/config.php';

class Livraison extends Database {

    public function toutes(): array {
        $res = $this->executer("
            SELECT l.*, cv.numero_commande, c.nom_client, d.nom_depot,
                   u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_livraison l
            JOIN tb_commande_vente cv ON l.id_commande_vente = cv.id_commande_vente
            JOIN tb_client c ON cv.id_client = c.id_client
            JOIN tb_depot d ON l.id_depot = d.id_depot
            JOIN tb_utilisateur u ON l.id_utilisateur = u.id_utilisateur
            ORDER BY l.date_livraison DESC
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parId(int $id): ?array {
        $res = $this->executer("
            SELECT l.*, cv.numero_commande, c.nom_client, d.nom_depot
            FROM tb_livraison l
            JOIN tb_commande_vente cv ON l.id_commande_vente = cv.id_commande_vente
            JOIN tb_client c ON cv.id_client = c.id_client
            JOIN tb_depot d ON l.id_depot = d.id_depot
            WHERE l.id_livraison=$1
        ", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function lignes(int $id): array {
        $res = $this->executer("
            SELECT l.*, p.nom_produit, p.code_produit, p.unite_mesure
            FROM tb_ligne_livraison l
            JOIN tb_produit p ON l.id_produit = p.id_produit
            WHERE l.id_livraison=$1
        ", [$id]);
        return $res ? $this->fetchTous($res) : [];
    }

    public function enregistrer(int $idCommande, int $idUtilisateur, int $idDepot, string $notes = ''): bool {
        $res = $this->executer("CALL proc_enregistrer_vente($1,$2,$3,$4)", [
            $idCommande, $idUtilisateur, $idDepot, $notes
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_livraison WHERE id_livraison=$1", [$id]);
        return $res !== false;
    }
}