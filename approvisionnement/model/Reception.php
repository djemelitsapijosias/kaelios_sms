<?php
require_once BASE_PATH . '/config.php';

class Reception extends Database {

    public function toutes(): array {
        $res = $this->executer("
            SELECT r.*, ca.numero_commande, f.nom_fournisseur, d.nom_depot,
                   u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_reception r
            JOIN tb_commande_achat ca ON r.id_commande_achat = ca.id_commande_achat
            JOIN tb_fournisseur f ON ca.id_fournisseur = f.id_fournisseur
            JOIN tb_depot d ON r.id_depot = d.id_depot
            JOIN tb_utilisateur u ON r.id_utilisateur = u.id_utilisateur
            ORDER BY r.date_reception DESC
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parId(int $id): ?array {
        $res = $this->executer("
            SELECT r.*, ca.numero_commande, f.nom_fournisseur, d.nom_depot
            FROM tb_reception r
            JOIN tb_commande_achat ca ON r.id_commande_achat = ca.id_commande_achat
            JOIN tb_fournisseur f ON ca.id_fournisseur = f.id_fournisseur
            JOIN tb_depot d ON r.id_depot = d.id_depot
            WHERE r.id_reception=$1
        ", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function lignes(int $id): array {
        $res = $this->executer("
            SELECT l.*, p.nom_produit, p.code_produit, p.unite_mesure
            FROM tb_ligne_reception l
            JOIN tb_produit p ON l.id_produit = p.id_produit
            WHERE l.id_reception=$1
        ", [$id]);
        return $res ? $this->fetchTous($res) : [];
    }

    public function enregistrer(int $idCommande, int $idUtilisateur, int $idDepot, string $notes = ''): bool {
        $res = $this->executer("CALL proc_enregistrer_reception($1,$2,$3,$4)", [
            $idCommande, $idUtilisateur, $idDepot, $notes
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_reception WHERE id_reception=$1", [$id]);
        return $res !== false;
    }
}