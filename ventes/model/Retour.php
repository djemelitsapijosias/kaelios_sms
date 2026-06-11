<?php
require_once BASE_PATH . '/config.php';

class Retour extends Database {

    public function tous(): array {
        $res = $this->executer("
            SELECT r.*, cv.numero_commande, c.nom_client, d.nom_depot,
                   u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_retour r
            JOIN tb_commande_vente cv ON r.id_commande_vente = cv.id_commande_vente
            JOIN tb_client c ON cv.id_client = c.id_client
            JOIN tb_depot d ON r.id_depot = d.id_depot
            JOIN tb_utilisateur u ON r.id_utilisateur = u.id_utilisateur
            ORDER BY r.date_retour DESC
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parId(int $id): ?array {
        $res = $this->executer("
            SELECT r.*, cv.numero_commande, c.nom_client, d.nom_depot
            FROM tb_retour r
            JOIN tb_commande_vente cv ON r.id_commande_vente = cv.id_commande_vente
            JOIN tb_client c ON cv.id_client = c.id_client
            JOIN tb_depot d ON r.id_depot = d.id_depot
            WHERE r.id_retour=$1
        ", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function lignes(int $id): array {
        $res = $this->executer("
            SELECT l.*, p.nom_produit, p.code_produit, p.unite_mesure
            FROM tb_ligne_retour l
            JOIN tb_produit p ON l.id_produit = p.id_produit
            WHERE l.id_retour=$1
        ", [$id]);
        return $res ? $this->fetchTous($res) : [];
    }

    public function ajouter(array $data): int|false {
        $numero = 'RET-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        $res = $this->executer("
            INSERT INTO tb_retour
                (id_commande_vente, id_utilisateur, id_depot, numero_retour, date_retour, motif)
            VALUES ($1,$2,$3,$4,$5,$6)
            RETURNING id_retour
        ", [
            $data['id_commande_vente'], $data['id_utilisateur'],
            $data['id_depot'], $numero,
            $data['date_retour'] ?? date('Y-m-d'),
            $data['motif'] ?? ''
        ]);
        if (!$res) return false;
        $row = $this->fetchUn($res);
        return $row ? (int)$row['id_retour'] : false;
    }

    public function ajouterLigne(int $idRetour, int $idProduit, int $quantite): bool {
        $res = $this->executer("
            INSERT INTO tb_ligne_retour (id_retour, id_produit, quantite_retournee)
            VALUES ($1,$2,$3)
        ", [$idRetour, $idProduit, $quantite]);
        return $res !== false;
    }

    public function valider(int $id, int $idUtilisateur): bool {
        $res = $this->executer("CALL proc_valider_retour($1,$2)", [$id, $idUtilisateur]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_retour WHERE id_retour=$1", [$id]);
        return $res !== false;
    }
}