<?php
require_once BASE_PATH . '/config.php';

class CommandeVente extends Database {

    public function toutes(): array {
        $res = $this->executer("SELECT * FROM v_commandes_vente ORDER BY date_commande DESC");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parId(int $id): ?array {
        $res = $this->executer("
            SELECT cv.*, c.nom_client, c.email AS email_client,
                   u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_commande_vente cv
            JOIN tb_client c ON cv.id_client = c.id_client
            JOIN tb_utilisateur u ON cv.id_utilisateur = u.id_utilisateur
            WHERE cv.id_commande_vente=$1
        ", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function lignes(int $id): array {
        $res = $this->executer("
            SELECT l.*, p.nom_produit, p.code_produit, p.unite_mesure
            FROM tb_ligne_commande_vente l
            JOIN tb_produit p ON l.id_produit = p.id_produit
            WHERE l.id_commande_vente=$1
        ", [$id]);
        return $res ? $this->fetchTous($res) : [];
    }

    public function ajouter(array $data): int|false {
        $numero = 'CV-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        $res = $this->executer("
            INSERT INTO tb_commande_vente
                (id_client, id_utilisateur, numero_commande,
                 date_commande, date_livraison_prevue, remise, notes)
            VALUES ($1,$2,$3,$4,$5,$6,$7)
            RETURNING id_commande_vente
        ", [
            $data['id_client'], $data['id_utilisateur'],
            $numero, $data['date_commande'],
            $data['date_livraison_prevue'] ?? null,
            $data['remise'] ?? 0,
            $data['notes'] ?? ''
        ]);
        if (!$res) return false;
        $row = $this->fetchUn($res);
        return $row ? (int)$row['id_commande_vente'] : false;
    }

    public function ajouterLigne(int $idCommande, array $ligne): bool {
        $res = $this->executer("
            INSERT INTO tb_ligne_commande_vente
                (id_commande_vente, id_produit, quantite, prix_unitaire, tva, remise_ligne)
            VALUES ($1,$2,$3,$4,$5,$6)
        ", [
            $idCommande, $ligne['id_produit'],
            $ligne['quantite'], $ligne['prix_unitaire'],
            $ligne['tva'] ?? 0,
            $ligne['remise_ligne'] ?? 0
        ]);
        return $res !== false;
    }

    public function supprimerLignes(int $idCommande): bool {
        $res = $this->executer("DELETE FROM tb_ligne_commande_vente WHERE id_commande_vente=$1", [$idCommande]);
        return $res !== false;
    }

    public function changerStatut(int $id, string $statut): bool {
        $res = $this->executer("
            UPDATE tb_commande_vente SET statut=$1, date_modification=NOW()
            WHERE id_commande_vente=$2
        ", [$statut, $id]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_commande_vente WHERE id_commande_vente=$1", [$id]);
        return $res !== false;
    }

    public function parClient(int $idClient): array {
        $res = $this->executer("
            SELECT * FROM v_commandes_vente WHERE id_commande_vente IN (
                SELECT id_commande_vente FROM tb_commande_vente WHERE id_client=$1
            ) ORDER BY date_commande DESC
        ", [$idClient]);
        return $res ? $this->fetchTous($res) : [];
    }
}
   
