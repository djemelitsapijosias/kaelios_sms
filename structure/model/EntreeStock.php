<?php
require_once BASE_PATH . '/config.php';

class EntreeStock extends Database {

    public function toutes(): array {
        $res = $this->executer("
            SELECT ms.*, p.nom_produit, p.code_produit, d.nom_depot,
                   u.nom AS nom_agent, u.prenom AS prenom_agent
            FROM tb_mouvement_stock ms
            JOIN tb_produit p ON ms.id_produit = p.id_produit
            JOIN tb_depot d ON ms.id_depot = d.id_depot
            JOIN tb_utilisateur u ON ms.id_utilisateur = u.id_utilisateur
            WHERE ms.type_mouvement IN ('entree_achat','entree_don','ajustement_pos','ajustement_neg')
            ORDER BY ms.date_mouvement DESC
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function enregistrer(array $data): bool {
        $res = $this->executer("
            INSERT INTO tb_mouvement_stock
                (id_produit, id_depot, id_utilisateur, type_mouvement, quantite, notes, date_mouvement)
            VALUES ($1,$2,$3,$4,$5,$6,NOW())
        ", [
            $data['id_produit'], $data['id_depot'], $data['id_utilisateur'],
            $data['type_mouvement'], $data['quantite'], $data['notes'] ?? ''
        ]);
        if ($res) {
            $this->executer("
                INSERT INTO tb_stock (id_produit, id_depot, quantite)
                VALUES ($1,$2,$3)
                ON CONFLICT (id_produit, id_depot)
                DO UPDATE SET quantite = tb_stock.quantite + $3, date_maj = NOW()
            ", [$data['id_produit'], $data['id_depot'], $data['quantite']]);
        }
        return $res !== false;
    }
}
