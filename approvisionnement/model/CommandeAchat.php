<?php
require_once BASE_PATH . '/config.php';

class CommandeAchat extends Database {

    public function toutes(): array {
        $res = $this->executer("
            SELECT ca.*, f.nom_fournisseur,
                   u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_commande_achat ca
            JOIN tb_fournisseur f ON ca.id_fournisseur = f.id_fournisseur
            JOIN tb_utilisateur u ON ca.id_utilisateur = u.id_utilisateur
            ORDER BY ca.date_commande DESC
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parId(int $id): ?array {
        $res = $this->executer("
            SELECT ca.*, f.nom_fournisseur, f.telephone AS telephone_fournisseur,
                   u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_commande_achat ca
            JOIN tb_fournisseur f ON ca.id_fournisseur = f.id_fournisseur
            JOIN tb_utilisateur u ON ca.id_utilisateur = u.id_utilisateur
            WHERE ca.id_commande_achat = \$1
        ", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function lignes(int $idCommande): array {
        $res = $this->executer("
            SELECT l.*, p.nom_produit, p.code_produit, p.unite_mesure
            FROM tb_ligne_commande_achat l
            JOIN tb_produit p ON l.id_produit = p.id_produit
            WHERE l.id_commande_achat = \$1
        ", [$idCommande]);
        return $res ? $this->fetchTous($res) : [];
    }

    public function ajouter(array $data): mixed {
        $numero = 'CA-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        $res = $this->executer("
            INSERT INTO tb_commande_achat
                (id_fournisseur, id_utilisateur, numero_commande, date_commande,
                 date_livraison_prevue, notes, statut)
            VALUES (\$1,\$2,\$3,\$4,\$5,\$6,'brouillon')
            RETURNING id_commande_achat
        ", [
            $data['id_fournisseur'], $data['id_utilisateur'], $numero,
            $data['date_commande'], $data['date_livraison_prevue'] ?: null,
            $data['notes'] ?? ''
        ]);
        if (!$res) return false;
        $row = $this->fetchUn($res);
        return $row ? (int)$row['id_commande_achat'] : false;
    }

    public function ajouterLigne(int $idCommande, array $ligne): bool {
        $qte  = (int)$ligne['quantite'];
        $pu   = (float)$ligne['prix_unitaire'];
        $tva  = (float)($ligne['tva'] ?? 0);
        $mt   = $qte * $pu * (1 + $tva / 100);
        $res  = $this->executer("
            INSERT INTO tb_ligne_commande_achat
                (id_commande_achat, id_produit, quantite_commandee, prix_unitaire, tva, montant_ligne)
            VALUES (\$1,\$2,\$3,\$4,\$5,\$6)
        ", [$idCommande, $ligne['id_produit'], $qte, $pu, $tva, $mt]);
        if ($res) {
            $this->executer("
                UPDATE tb_commande_achat
                SET montant_total = COALESCE(montant_total,0) + \$1
                WHERE id_commande_achat = \$2
            ", [$mt, $idCommande]);
        }
        return $res !== false;
    }

    public function changerStatut(int $id, string $statut): bool {
        $res = $this->executer("
            UPDATE tb_commande_achat SET statut=\$1, date_modification=NOW()
            WHERE id_commande_achat=\$2
        ", [$statut, $id]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $this->executer("DELETE FROM tb_ligne_commande_achat WHERE id_commande_achat=\$1", [$id]);
        $res = $this->executer("DELETE FROM tb_commande_achat WHERE id_commande_achat=\$1 AND statut='brouillon'", [$id]);
        return $res !== false;
    }

    public function parPeriode(string $debut, string $fin): array {
        $res = $this->executer("
            SELECT ca.*, f.nom_fournisseur
            FROM tb_commande_achat ca
            JOIN tb_fournisseur f ON ca.id_fournisseur = f.id_fournisseur
            WHERE DATE(ca.date_commande) BETWEEN \$1 AND \$2
            ORDER BY ca.date_commande DESC
        ", [$debut, $fin]);
        return $res ? $this->fetchTous($res) : [];
    }
}
