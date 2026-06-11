<?php
require_once BASE_PATH . '/config.php';

class Paiement extends Database {

    public function parFacture(int $idFacture): array {
        $res = $this->executer("
            SELECT p.*, u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_paiement p
            JOIN tb_utilisateur u ON p.id_utilisateur = u.id_utilisateur
            WHERE p.id_facture_client=$1
            ORDER BY p.date_paiement DESC
        ", [$idFacture]);
        return $res ? $this->fetchTous($res) : [];
    }
    public function parId(int $id): ?array {
        $res = $this->executer("SELECT * FROM tb_paiement WHERE id_paiement=$1", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }
    public function enregistrer(int $idFacture, int $idUtilisateur, float $montant, string $mode, string $reference = '', string $notes = ''): bool {
        $res = $this->executer("CALL proc_enregistrer_paiement($1,$2,$3,$4,$5,$6)", [
            $idFacture, $idUtilisateur, $montant, $mode, $reference, $notes
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_paiement WHERE id_paiement=$1", [$id]);
        return $res !== false;
    }

    public function tous(): array {
        $res = $this->executer("
            SELECT p.*, fc.numero_facture, c.nom_client,
                   u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_paiement p
            JOIN tb_facture_client fc ON p.id_facture_client = fc.id_facture_client
            JOIN tb_client c ON fc.id_client = c.id_client
            JOIN tb_utilisateur u ON p.id_utilisateur = u.id_utilisateur
            ORDER BY p.date_paiement DESC
        ");
        return $res ? $this->fetchTous($res) : [];
    }
}
