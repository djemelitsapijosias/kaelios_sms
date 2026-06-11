<?php
require_once BASE_PATH . '/config.php';

class Utilisateur extends Database {

    public function tous(): array {
        $res = $this->executer("
            SELECT u.*, r.code_role, r.nom_role, g.code_groupe, g.nom_groupe
            FROM tb_utilisateur u
            JOIN tb_role r ON u.id_role = r.id_role
            JOIN tb_groupe g ON u.id_groupe = g.id_groupe
            ORDER BY u.nom, u.prenom
        ");
        return $res ? $this->fetchTous($res) : [];
    }

    public function parId(int $id): ?array {
        $res = $this->executer("
            SELECT u.*, r.code_role, r.nom_role, g.code_groupe, g.nom_groupe
            FROM tb_utilisateur u
            JOIN tb_role r ON u.id_role = r.id_role
            JOIN tb_groupe g ON u.id_groupe = g.id_groupe
            WHERE u.id_utilisateur = $1
        ", [$id]);
        return $res ? $this->fetchUn($res) : null;
    }
    public function parLogin(string $login): ?array {
        $res = $this->executer("
            SELECT u.*, r.code_role, r.nom_role, g.code_groupe, g.nom_groupe
            FROM tb_utilisateur u
            JOIN tb_role r ON u.id_role = r.id_role
            JOIN tb_groupe g ON u.id_groupe = g.id_groupe
            WHERE u.login = $1 AND u.actif = TRUE
        ", [$login]);
        return $res ? $this->fetchUn($res) : null;
    }

    public function verifierMotDePasse(string $login, string $mdp): ?array {
        $utilisateur = $this->parLogin($login);
        if (!$utilisateur) return null;
        if (password_verify($mdp, $utilisateur['mot_de_passe'])) {
            $this->mettreAJourDerniereConnexion($utilisateur['id_utilisateur']);
            return $utilisateur;
        }
        return null;
    }

    public function ajouter(array $data): bool {
        $hash = password_hash($data['mot_de_passe'], PASSWORD_BCRYPT);
        $res = $this->executer("
            INSERT INTO tb_utilisateur (id_groupe, id_role, nom, prenom, email, login, mot_de_passe)
            VALUES ($1,$2,$3,$4,$5,$6,$7)
        ", [
            $data['id_groupe'], $data['id_role'],
            $data['nom'], $data['prenom'],
            $data['email'], $data['login'], $hash
        ]);
        return $res !== false;
    }

    public function modifier(int $id, array $data): bool {
        $res = $this->executer("
            UPDATE tb_utilisateur
            SET id_groupe=$1, id_role=$2, nom=$3, prenom=$4,
                email=$5, login=$6, actif=$7, date_modification=NOW()
            WHERE id_utilisateur=$8
        ", [
            $data['id_groupe'], $data['id_role'],
            $data['nom'], $data['prenom'],
            $data['email'], $data['login'],
            $data['actif'] ? 'true' : 'false',
            $id
        ]);
        return $res !== false;
    }

    public function changerMotDePasse(int $id, string $nouveauMdp): bool {
        $hash = password_hash($nouveauMdp, PASSWORD_BCRYPT);
        $res = $this->executer("
            UPDATE tb_utilisateur SET mot_de_passe=$1, date_modification=NOW()
            WHERE id_utilisateur=$2
        ", [$hash, $id]);
        return $res !== false;
    }

    public function supprimer(int $id): bool {
        $res = $this->executer("DELETE FROM tb_utilisateur WHERE id_utilisateur=$1", [$id]);
        return $res !== false;
    }

    public function loginExiste(string $login, int $excludeId = 0): bool {
        $res = $this->executer("
            SELECT id_utilisateur FROM tb_utilisateur
            WHERE login=$1 AND id_utilisateur != $2
        ", [$login, $excludeId]);
        return $res && $this->nbLignes($res) > 0;
    }

    public function emailExiste(string $email, int $excludeId = 0): bool {
        $res = $this->executer("
            SELECT id_utilisateur FROM tb_utilisateur
            WHERE email=$1 AND id_utilisateur != $2
        ", [$email, $excludeId]);
        return $res && $this->nbLignes($res) > 0;
    }

    public function mettreAJourDerniereConnexion(int $id): void {
        $this->executer("
            UPDATE tb_utilisateur SET derniere_connexion=NOW() WHERE id_utilisateur=$1
        ", [$id]);
    }

    public function permissions(int $idUtilisateur): array {
        $res = $this->executer("
            SELECT p.code_permission
            FROM tb_permission p
            JOIN tb_role_permission rp ON p.id_permission = rp.id_permission
            JOIN tb_utilisateur u ON u.id_role = rp.id_role
            WHERE u.id_utilisateur = $1
        ", [$idUtilisateur]);
        if (!$res) return [];
        $perms = [];
        while ($row = pg_fetch_assoc($res)) {
            $perms[] = $row['code_permission'];
        }
        return $perms;
    }
}

