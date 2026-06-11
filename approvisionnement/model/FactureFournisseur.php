<?php
require_once BASE_PATH . '/config.php';

class FactureFournisseur extends Database {

    public function toutes(): array {
        $res = $this->executer("
            SELECT ff.*, f.nom_fournisseur, u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_facture_fournisseur ff
            JOIN tb_fournisseur f ON ff.id_fournisseur = f.id_fournisseur
            JOIN tb_utilisateur u ON ff.id_utilisateur = u.id_utilisateur
            ORDER BY ff.date_facture DESC
        ");
        return $res ? $this->fetchTous($res) : [];
    }
    public function parId(int $id): ?array {
        $res = $this->executer("
            SELECT ff.*, f.nom_fournisseur
            FROM tb_facture_fournisseur ff
            JOIN tb_fournisseur f ON ff.id_fournisseur = f.id_fournisseur
            WHERE ff.id_facture_fourn=$1
        ", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }
    public function ajouter(array $data): bool {
        $res = $this->executer("
            INSERT INTO tb_facture_fournisseur
                (id_fournisseur, id_commande_achat, id_utilisateur, numero_facture,
                 date_facture, date_echeance, montant_ht, montant_tva, montant_ttc, notes)
            VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10)
        ", [
            $data['id_fournisseur'], $data['id_commande_achat'] ?: null,
            $data['id_utilisateur'], $data['numero_facture'],
            $data['date_facture'], $data['date_echeance'] ?? null,
            $data['montant_ht'], $data['montant_tva'], $data['montant_ttc'],
            $data['notes'] ?? ''
        ]);
        return $res !== false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_facture_fournisseur
            SET montant_ht=$1, montant_tva=$2, montant_ttc=$3,
                date_echeance=$4, statut_paiement=$5, notes=$6, date_modification=NOW()
            WHERE id_facture_fourn=$7
        ", [
            $data['montant_ht'], $data['montant_tva'], $data['montant_ttc'],
            $data['date_echeance'] ?? null, $data['statut_paiement'],
            $data['notes'] ?? '', $id
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_facture_fournisseur WHERE id_facture_fourn=$1", [$id]);
        return $res !== false;
    }
}