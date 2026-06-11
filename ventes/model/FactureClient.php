<?php
require_once BASE_PATH . '/config.php';

class FactureClient extends Database {

    public function toutes(): array {
        $res = $this->executer("
            SELECT fc.*, c.nom_client, u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_facture_client fc
            JOIN tb_client c ON fc.id_client = c.id_client
            JOIN tb_utilisateur u ON fc.id_utilisateur = u.id_utilisateur
            ORDER BY fc.date_facture DESC
        ");
        return $res ? $this->fetchTous($res) : [];
    }
    public function parId(int $id): ?array {
        $res = $this->executer("
            SELECT fc.*, c.nom_client, c.email AS email_client,
                   c.telephone AS tel_client, c.adresse AS adresse_client
            FROM tb_facture_client fc
            JOIN tb_client c ON fc.id_client = c.id_client
            WHERE fc.id_facture_client=$1
        ", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }
    public function impayees(): array {
        $res = $this->executer("SELECT * FROM v_factures_impayees ORDER BY date_echeance ASC");
        return $res ? $this->fetchTous($res) : [];
    }

    public function ajouter(array $data): int|false {
        $numero = 'FAC-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
        $res = $this->executer("
            INSERT INTO tb_facture_client
                (id_client, id_commande_vente, id_utilisateur, numero_facture,
                 date_facture, date_echeance, montant_ht, montant_tva, montant_ttc, notes)
            VALUES ($1,$2,$3,$4,$5,$6,$7,$8,$9,$10)
            RETURNING id_facture_client
        ", [
            $data['id_client'], $data['id_commande_vente'] ?: null,
            $data['id_utilisateur'], $numero,
            $data['date_facture'] ?? date('Y-m-d'),
            $data['date_echeance'] ?? null,
            $data['montant_ht'], $data['montant_tva'], $data['montant_ttc'],
            $data['notes'] ?? ''
        ]);
        if (!$res) return false;
        $row = $this->fetchUn($res);
        return $row ? (int)$row['id_facture_client'] : false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_facture_client
            SET montant_ht=$1, montant_tva=$2, montant_ttc=$3,
                date_echeance=$4, notes=$5, date_modification=NOW()
            WHERE id_facture_client=$6
        ", [
            $data['montant_ht'], $data['montant_tva'], $data['montant_ttc'],
            $data['date_echeance'] ?? null, $data['notes'] ?? '', $id
        ]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_facture_client WHERE id_facture_client=$1", [$id]);
        return $res !== false;
    }

    public function totalPaye(int $id): float {
        $res = $this->executer("
            SELECT COALESCE(SUM(montant),0) AS total FROM tb_paiement WHERE id_facture_client=$1
        ", [$id]);
        $row = $res ? $this->fetchUn($res) : null;
        return $row ? (float)$row['total'] : 0;
    }
}
