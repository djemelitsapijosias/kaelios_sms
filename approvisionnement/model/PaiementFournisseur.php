<?php
require_once BASE_PATH . '/config.php';

class PaiementFournisseur extends Database {

    public function parFacture(int $idFacture): array {
        $res = $this->executer("
            SELECT p.*, u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_paiement_fournisseur p
            JOIN tb_utilisateur u ON p.id_utilisateur = u.id_utilisateur
            WHERE p.id_facture_fourn = $1
            ORDER BY p.date_paiement DESC
        ", [$idFacture]);
        return $res ? $this->fetchTous($res) : [];
    }

    public function enregistrer(int $idFactureFourn, int $idUtilisateur, float $montant, string $mode, string $reference = '', string $notes = ''): bool {
        $res = $this->executer("
            INSERT INTO tb_paiement_fournisseur
                (id_facture_fourn, id_utilisateur, montant, mode_paiement, reference, notes)
            VALUES ($1,$2,$3,$4,$5,$6)
        ", [$idFactureFourn, $idUtilisateur, $montant, $mode, $reference, $notes]);
        if ($res) {
            // Update facture status
            $this->executer("
                UPDATE tb_facture_fournisseur
                SET montant_paye = COALESCE(montant_paye,0) + $1,
                    statut_paiement = CASE
                        WHEN COALESCE(montant_paye,0) + $1 >= montant_ttc THEN 'payée'
                        ELSE 'partiel'
                    END,
                    date_modification = NOW()
                WHERE id_facture_fourn = $2
            ", [$montant, $idFactureFourn]);
        }
        return $res !== false;
    }

    public function tous(): array {
        $res = $this->executer("
            SELECT p.*, ff.numero_facture, f.nom_fournisseur,
                   u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_paiement_fournisseur p
            JOIN tb_facture_fournisseur ff ON p.id_facture_fourn = ff.id_facture_fourn
            JOIN tb_fournisseur f ON ff.id_fournisseur = f.id_fournisseur
            JOIN tb_utilisateur u ON p.id_utilisateur = u.id_utilisateur
            ORDER BY p.date_paiement DESC
        ");
        return $res ? $this->fetchTous($res) : [];
    }
}
