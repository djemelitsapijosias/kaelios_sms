<?php
require_once BASE_PATH . '/config.php';

class CategorieClient extends Database {

    public function toutes(): array {
        $res = $this->executer("SELECT * FROM tb_categorie_client ORDER BY nom_categorie");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parId(int $id): ?array {
        $res = $this->executer("SELECT * FROM tb_categorie_client WHERE id_categorie_client=$1", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function ajouter(array $data): bool {
        $res = $this->executer("
            INSERT INTO tb_categorie_client (nom_categorie, description, remise_defaut)
            VALUES ($1,$2,$3)
        ", [$data['nom_categorie'], $data['description']??'', $data['remise_defaut']??0]);
        return $res !== false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_categorie_client SET nom_categorie=$1, description=$2, remise_defaut=$3
            WHERE id_categorie_client=$4
        ", [$data['nom_categorie'], $data['description']??'', $data['remise_defaut']??0, $id]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_categorie_client WHERE id_categorie_client=$1", [$id]);
        return $res !== false;
    }
}
