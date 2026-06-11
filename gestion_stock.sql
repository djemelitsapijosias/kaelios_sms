-- =============================================================
--  GESTION DE STOCK - Script SQL PostgreSQL Complet
--  Tables + Contraintes + Index + Procédures + Triggers + Vues
-- =============================================================

-- -------------------------------------------------------------
-- 0. EXTENSIONS
-- -------------------------------------------------------------
CREATE EXTENSION IF NOT EXISTS "pgcrypto";


-- =============================================================
-- 1. TABLES - MODULE STRUCTURE GLOBALE
-- =============================================================

CREATE TABLE tb_famille_produit (
    id_famille      SERIAL PRIMARY KEY,
    code_famille    VARCHAR(20)  NOT NULL UNIQUE,
    nom_famille     VARCHAR(100) NOT NULL,
    description     TEXT,
    actif           BOOLEAN      NOT NULL DEFAULT TRUE,
    date_creation   TIMESTAMP    NOT NULL DEFAULT NOW(),
    date_modification TIMESTAMP
);

CREATE TABLE tb_categorie_produit (
    id_categorie    SERIAL PRIMARY KEY,
    id_famille      INT          NOT NULL REFERENCES tb_famille_produit(id_famille),
    code_categorie  VARCHAR(20)  NOT NULL UNIQUE,
    nom_categorie   VARCHAR(100) NOT NULL,
    description     TEXT,
    actif           BOOLEAN      NOT NULL DEFAULT TRUE,
    date_creation   TIMESTAMP    NOT NULL DEFAULT NOW(),
    date_modification TIMESTAMP
);

CREATE TABLE tb_depot (
    id_depot        SERIAL PRIMARY KEY,
    code_depot      VARCHAR(20)  NOT NULL UNIQUE,
    nom_depot       VARCHAR(100) NOT NULL,
    adresse         TEXT,
    responsable     VARCHAR(100),
    actif           BOOLEAN      NOT NULL DEFAULT TRUE,
    date_creation   TIMESTAMP    NOT NULL DEFAULT NOW(),
    date_modification TIMESTAMP
);

CREATE TABLE tb_produit (
    id_produit      SERIAL PRIMARY KEY,
    id_categorie    INT          NOT NULL REFERENCES tb_categorie_produit(id_categorie),
    code_produit    VARCHAR(30)  NOT NULL UNIQUE,
    nom_produit     VARCHAR(150) NOT NULL,
    description     TEXT,
    unite_mesure    VARCHAR(20)  NOT NULL DEFAULT 'unité',
    prix_achat      NUMERIC(15,2) NOT NULL DEFAULT 0,
    prix_vente      NUMERIC(15,2) NOT NULL DEFAULT 0,
    tva             NUMERIC(5,2) NOT NULL DEFAULT 0,
    stock_min       INT          NOT NULL DEFAULT 0,
    stock_max       INT          NOT NULL DEFAULT 0,
    actif           BOOLEAN      NOT NULL DEFAULT TRUE,
    date_creation   TIMESTAMP    NOT NULL DEFAULT NOW(),
    date_modification TIMESTAMP
);

CREATE TABLE tb_stock (
    id_stock        SERIAL PRIMARY KEY,
    id_produit      INT          NOT NULL REFERENCES tb_produit(id_produit),
    id_depot        INT          NOT NULL REFERENCES tb_depot(id_depot),
    quantite        INT          NOT NULL DEFAULT 0,
    date_maj        TIMESTAMP    NOT NULL DEFAULT NOW(),
    UNIQUE(id_produit, id_depot)
);

CREATE TABLE tb_categorie_client (
    id_categorie_client SERIAL PRIMARY KEY,
    code_categorie      VARCHAR(20)  NOT NULL UNIQUE,
    nom_categorie       VARCHAR(100) NOT NULL,
    remise_defaut       NUMERIC(5,2) NOT NULL DEFAULT 0,
    description         TEXT,
    actif               BOOLEAN      NOT NULL DEFAULT TRUE,
    date_creation       TIMESTAMP    NOT NULL DEFAULT NOW()
);


-- =============================================================
-- 2. TABLES - MODULE UTILISATEURS
-- =============================================================

CREATE TABLE tb_groupe (
    id_groupe       SERIAL PRIMARY KEY,
    code_groupe     VARCHAR(30)  NOT NULL UNIQUE,
    nom_groupe      VARCHAR(100) NOT NULL,
    description     TEXT,
    actif           BOOLEAN      NOT NULL DEFAULT TRUE,
    date_creation   TIMESTAMP    NOT NULL DEFAULT NOW()
);

CREATE TABLE tb_role (
    id_role         SERIAL PRIMARY KEY,
    code_role       VARCHAR(30)  NOT NULL UNIQUE,
    nom_role        VARCHAR(100) NOT NULL,
    description     TEXT,
    actif           BOOLEAN      NOT NULL DEFAULT TRUE,
    date_creation   TIMESTAMP    NOT NULL DEFAULT NOW()
);

CREATE TABLE tb_permission (
    id_permission   SERIAL PRIMARY KEY,
    code_permission VARCHAR(50)  NOT NULL UNIQUE,
    nom_permission  VARCHAR(150) NOT NULL,
    module          VARCHAR(50)  NOT NULL,
    description     TEXT
);

CREATE TABLE tb_role_permission (
    id_role         INT NOT NULL REFERENCES tb_role(id_role) ON DELETE CASCADE,
    id_permission   INT NOT NULL REFERENCES tb_permission(id_permission) ON DELETE CASCADE,
    PRIMARY KEY (id_role, id_permission)
);

CREATE TABLE tb_utilisateur (
    id_utilisateur  SERIAL PRIMARY KEY,
    id_groupe       INT          NOT NULL REFERENCES tb_groupe(id_groupe),
    id_role         INT          NOT NULL REFERENCES tb_role(id_role),
    nom             VARCHAR(100) NOT NULL,
    prenom          VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    login           VARCHAR(50)  NOT NULL UNIQUE,
    mot_de_passe    VARCHAR(255) NOT NULL,
    actif           BOOLEAN      NOT NULL DEFAULT TRUE,
    derniere_connexion TIMESTAMP,
    date_creation   TIMESTAMP    NOT NULL DEFAULT NOW(),
    date_modification TIMESTAMP
);


-- =============================================================
-- 3. TABLES - MODULE APPROVISIONNEMENT
-- =============================================================

CREATE TABLE tb_fournisseur (
    id_fournisseur  SERIAL PRIMARY KEY,
    code_fournisseur VARCHAR(20) NOT NULL UNIQUE,
    nom_fournisseur VARCHAR(150) NOT NULL,
    adresse         TEXT,
    telephone       VARCHAR(20),
    email           VARCHAR(150),
    contact         VARCHAR(100),
    conditions_paiement VARCHAR(100),
    actif           BOOLEAN      NOT NULL DEFAULT TRUE,
    date_creation   TIMESTAMP    NOT NULL DEFAULT NOW(),
    date_modification TIMESTAMP
);

CREATE TABLE tb_commande_achat (
    id_commande_achat SERIAL PRIMARY KEY,
    id_fournisseur    INT          NOT NULL REFERENCES tb_fournisseur(id_fournisseur),
    id_utilisateur    INT          NOT NULL REFERENCES tb_utilisateur(id_utilisateur),
    numero_commande   VARCHAR(30)  NOT NULL UNIQUE,
    date_commande     DATE         NOT NULL DEFAULT CURRENT_DATE,
    date_livraison_prevue DATE,
    statut            VARCHAR(20)  NOT NULL DEFAULT 'brouillon'
                      CHECK (statut IN ('brouillon','confirmée','reçue','annulée')),
    montant_total     NUMERIC(15,2) NOT NULL DEFAULT 0,
    notes             TEXT,
    date_creation     TIMESTAMP    NOT NULL DEFAULT NOW(),
    date_modification TIMESTAMP
);

CREATE TABLE tb_ligne_commande_achat (
    id_ligne          SERIAL PRIMARY KEY,
    id_commande_achat INT          NOT NULL REFERENCES tb_commande_achat(id_commande_achat) ON DELETE CASCADE,
    id_produit        INT          NOT NULL REFERENCES tb_produit(id_produit),
    quantite_commandee INT         NOT NULL CHECK (quantite_commandee > 0),
    prix_unitaire     NUMERIC(15,2) NOT NULL CHECK (prix_unitaire >= 0),
    tva               NUMERIC(5,2) NOT NULL DEFAULT 0,
    montant_ligne     NUMERIC(15,2) NOT NULL DEFAULT 0
);

CREATE TABLE tb_reception (
    id_reception      SERIAL PRIMARY KEY,
    id_commande_achat INT          NOT NULL REFERENCES tb_commande_achat(id_commande_achat),
    id_utilisateur    INT          NOT NULL REFERENCES tb_utilisateur(id_utilisateur),
    id_depot          INT          NOT NULL REFERENCES tb_depot(id_depot),
    numero_reception  VARCHAR(30)  NOT NULL UNIQUE,
    date_reception    DATE         NOT NULL DEFAULT CURRENT_DATE,
    statut            VARCHAR(20)  NOT NULL DEFAULT 'partielle'
                      CHECK (statut IN ('partielle','complète','annulée')),
    notes             TEXT,
    date_creation     TIMESTAMP    NOT NULL DEFAULT NOW()
);

CREATE TABLE tb_ligne_reception (
    id_ligne_reception SERIAL PRIMARY KEY,
    id_reception       INT         NOT NULL REFERENCES tb_reception(id_reception) ON DELETE CASCADE,
    id_produit         INT         NOT NULL REFERENCES tb_produit(id_produit),
    quantite_recue     INT         NOT NULL CHECK (quantite_recue > 0)
);

CREATE TABLE tb_facture_fournisseur (
    id_facture_fourn  SERIAL PRIMARY KEY,
    id_fournisseur    INT          NOT NULL REFERENCES tb_fournisseur(id_fournisseur),
    id_commande_achat INT          REFERENCES tb_commande_achat(id_commande_achat),
    id_utilisateur    INT          NOT NULL REFERENCES tb_utilisateur(id_utilisateur),
    numero_facture    VARCHAR(50)  NOT NULL UNIQUE,
    date_facture      DATE         NOT NULL DEFAULT CURRENT_DATE,
    date_echeance     DATE,
    montant_ht        NUMERIC(15,2) NOT NULL DEFAULT 0,
    montant_tva       NUMERIC(15,2) NOT NULL DEFAULT 0,
    montant_ttc       NUMERIC(15,2) NOT NULL DEFAULT 0,
    statut_paiement   VARCHAR(20)  NOT NULL DEFAULT 'impayée'
                      CHECK (statut_paiement IN ('impayée','partielle','payée')),
    notes             TEXT,
    date_creation     TIMESTAMP    NOT NULL DEFAULT NOW(),
    date_modification TIMESTAMP
);


-- =============================================================
-- 4. TABLES - MODULE VENTES
-- =============================================================

CREATE TABLE tb_client (
    id_client         SERIAL PRIMARY KEY,
    id_categorie_client INT        REFERENCES tb_categorie_client(id_categorie_client),
    code_client       VARCHAR(20)  NOT NULL UNIQUE,
    nom_client        VARCHAR(150) NOT NULL,
    adresse           TEXT,
    telephone         VARCHAR(20),
    email             VARCHAR(150),
    contact           VARCHAR(100),
    limite_credit     NUMERIC(15,2) NOT NULL DEFAULT 0,
    actif             BOOLEAN      NOT NULL DEFAULT TRUE,
    date_creation     TIMESTAMP    NOT NULL DEFAULT NOW(),
    date_modification TIMESTAMP
);

CREATE TABLE tb_commande_vente (
    id_commande_vente SERIAL PRIMARY KEY,
    id_client         INT          NOT NULL REFERENCES tb_client(id_client),
    id_utilisateur    INT          NOT NULL REFERENCES tb_utilisateur(id_utilisateur),
    numero_commande   VARCHAR(30)  NOT NULL UNIQUE,
    date_commande     DATE         NOT NULL DEFAULT CURRENT_DATE,
    date_livraison_prevue DATE,
    statut            VARCHAR(20)  NOT NULL DEFAULT 'brouillon'
                      CHECK (statut IN ('brouillon','confirmée','livrée','annulée','retournée')),
    montant_total     NUMERIC(15,2) NOT NULL DEFAULT 0,
    remise            NUMERIC(5,2) NOT NULL DEFAULT 0,
    notes             TEXT,
    date_creation     TIMESTAMP    NOT NULL DEFAULT NOW(),
    date_modification TIMESTAMP
);

CREATE TABLE tb_ligne_commande_vente (
    id_ligne          SERIAL PRIMARY KEY,
    id_commande_vente INT          NOT NULL REFERENCES tb_commande_vente(id_commande_vente) ON DELETE CASCADE,
    id_produit        INT          NOT NULL REFERENCES tb_produit(id_produit),
    quantite          INT          NOT NULL CHECK (quantite > 0),
    prix_unitaire     NUMERIC(15,2) NOT NULL CHECK (prix_unitaire >= 0),
    tva               NUMERIC(5,2) NOT NULL DEFAULT 0,
    remise_ligne      NUMERIC(5,2) NOT NULL DEFAULT 0,
    montant_ligne     NUMERIC(15,2) NOT NULL DEFAULT 0
);

CREATE TABLE tb_livraison (
    id_livraison      SERIAL PRIMARY KEY,
    id_commande_vente INT          NOT NULL REFERENCES tb_commande_vente(id_commande_vente),
    id_utilisateur    INT          NOT NULL REFERENCES tb_utilisateur(id_utilisateur),
    id_depot          INT          NOT NULL REFERENCES tb_depot(id_depot),
    numero_livraison  VARCHAR(30)  NOT NULL UNIQUE,
    date_livraison    DATE         NOT NULL DEFAULT CURRENT_DATE,
    statut            VARCHAR(20)  NOT NULL DEFAULT 'en cours'
                      CHECK (statut IN ('en cours','livrée','annulée')),
    notes             TEXT,
    date_creation     TIMESTAMP    NOT NULL DEFAULT NOW()
);

CREATE TABLE tb_ligne_livraison (
    id_ligne_livraison SERIAL PRIMARY KEY,
    id_livraison       INT         NOT NULL REFERENCES tb_livraison(id_livraison) ON DELETE CASCADE,
    id_produit         INT         NOT NULL REFERENCES tb_produit(id_produit),
    quantite_livree    INT         NOT NULL CHECK (quantite_livree > 0)
);

CREATE TABLE tb_facture_client (
    id_facture_client SERIAL PRIMARY KEY,
    id_client         INT          NOT NULL REFERENCES tb_client(id_client),
    id_commande_vente INT          REFERENCES tb_commande_vente(id_commande_vente),
    id_utilisateur    INT          NOT NULL REFERENCES tb_utilisateur(id_utilisateur),
    numero_facture    VARCHAR(50)  NOT NULL UNIQUE,
    date_facture      DATE         NOT NULL DEFAULT CURRENT_DATE,
    date_echeance     DATE,
    montant_ht        NUMERIC(15,2) NOT NULL DEFAULT 0,
    montant_tva       NUMERIC(15,2) NOT NULL DEFAULT 0,
    montant_ttc       NUMERIC(15,2) NOT NULL DEFAULT 0,
    statut_paiement   VARCHAR(20)  NOT NULL DEFAULT 'impayée'
                      CHECK (statut_paiement IN ('impayée','partielle','payée')),
    notes             TEXT,
    date_creation     TIMESTAMP    NOT NULL DEFAULT NOW(),
    date_modification TIMESTAMP
);

CREATE TABLE tb_paiement (
    id_paiement       SERIAL PRIMARY KEY,
    id_facture_client INT          NOT NULL REFERENCES tb_facture_client(id_facture_client),
    id_utilisateur    INT          NOT NULL REFERENCES tb_utilisateur(id_utilisateur),
    montant           NUMERIC(15,2) NOT NULL CHECK (montant > 0),
    mode_paiement     VARCHAR(30)  NOT NULL
                      CHECK (mode_paiement IN ('espèces','virement','chèque','mobile money','autre')),
    reference         VARCHAR(100),
    date_paiement     DATE         NOT NULL DEFAULT CURRENT_DATE,
    notes             TEXT,
    date_creation     TIMESTAMP    NOT NULL DEFAULT NOW()
);

CREATE TABLE tb_retour (
    id_retour         SERIAL PRIMARY KEY,
    id_commande_vente INT          NOT NULL REFERENCES tb_commande_vente(id_commande_vente),
    id_utilisateur    INT          NOT NULL REFERENCES tb_utilisateur(id_utilisateur),
    id_depot          INT          NOT NULL REFERENCES tb_depot(id_depot),
    numero_retour     VARCHAR(30)  NOT NULL UNIQUE,
    date_retour       DATE         NOT NULL DEFAULT CURRENT_DATE,
    motif             TEXT,
    statut            VARCHAR(20)  NOT NULL DEFAULT 'en attente'
                      CHECK (statut IN ('en attente','validé','rejeté')),
    date_creation     TIMESTAMP    NOT NULL DEFAULT NOW()
);

CREATE TABLE tb_ligne_retour (
    id_ligne_retour   SERIAL PRIMARY KEY,
    id_retour         INT          NOT NULL REFERENCES tb_retour(id_retour) ON DELETE CASCADE,
    id_produit        INT          NOT NULL REFERENCES tb_produit(id_produit),
    quantite_retournee INT         NOT NULL CHECK (quantite_retournee > 0)
);


-- =============================================================
-- 5. TABLE - JOURNAL XML (traçabilité)
-- =============================================================

CREATE TABLE tb_journal_xml (
    id_journal        SERIAL PRIMARY KEY,
    id_utilisateur    INT          REFERENCES tb_utilisateur(id_utilisateur),
    table_concernee   VARCHAR(100) NOT NULL,
    action            VARCHAR(10)  NOT NULL CHECK (action IN ('INSERT','UPDATE','DELETE')),
    id_enregistrement INT          NOT NULL,
    anciennes_valeurs TEXT,
    nouvelles_valeurs TEXT,
    fichier_xml       VARCHAR(255),
    date_operation    TIMESTAMP    NOT NULL DEFAULT NOW()
);


-- =============================================================
-- 6. INDEX
-- =============================================================

CREATE INDEX idx_produit_categorie    ON tb_produit(id_categorie);
CREATE INDEX idx_produit_code         ON tb_produit(code_produit);
CREATE INDEX idx_stock_produit        ON tb_stock(id_produit);
CREATE INDEX idx_stock_depot          ON tb_stock(id_depot);
CREATE INDEX idx_cmd_achat_fourn      ON tb_commande_achat(id_fournisseur);
CREATE INDEX idx_cmd_achat_statut     ON tb_commande_achat(statut);
CREATE INDEX idx_reception_cmd        ON tb_reception(id_commande_achat);
CREATE INDEX idx_cmd_vente_client     ON tb_commande_vente(id_client);
CREATE INDEX idx_cmd_vente_statut     ON tb_commande_vente(statut);
CREATE INDEX idx_livraison_cmd        ON tb_livraison(id_commande_vente);
CREATE INDEX idx_facture_client_cli   ON tb_facture_client(id_client);
CREATE INDEX idx_paiement_facture     ON tb_paiement(id_facture_client);
CREATE INDEX idx_utilisateur_login    ON tb_utilisateur(login);
CREATE INDEX idx_journal_table        ON tb_journal_xml(table_concernee);
CREATE INDEX idx_journal_date         ON tb_journal_xml(date_operation);


-- =============================================================
-- 7. FONCTIONS UTILITAIRES
-- =============================================================

-- Générer un numéro unique avec préfixe + date + séquence
CREATE OR REPLACE FUNCTION fn_generer_numero(prefixe VARCHAR)
RETURNS VARCHAR AS $$
DECLARE
    numero VARCHAR;
BEGIN
    numero := prefixe || TO_CHAR(NOW(), 'YYYYMMDD') || '-' || LPAD(NEXTVAL('seq_numero_doc')::TEXT, 5, '0');
    RETURN numero;
END;
$$ LANGUAGE plpgsql;

CREATE SEQUENCE IF NOT EXISTS seq_numero_doc START 1;

-- Calculer le montant total d'une commande achat
CREATE OR REPLACE FUNCTION fn_calcul_total_commande_achat(p_id INT)
RETURNS NUMERIC AS $$
DECLARE
    total NUMERIC;
BEGIN
    SELECT COALESCE(SUM(montant_ligne), 0) INTO total
    FROM tb_ligne_commande_achat
    WHERE id_commande_achat = p_id;
    RETURN total;
END;
$$ LANGUAGE plpgsql;

-- Calculer le montant total d'une commande vente
CREATE OR REPLACE FUNCTION fn_calcul_total_commande_vente(p_id INT)
RETURNS NUMERIC AS $$
DECLARE
    total NUMERIC;
BEGIN
    SELECT COALESCE(SUM(montant_ligne * (1 - remise_ligne / 100)), 0) INTO total
    FROM tb_ligne_commande_vente
    WHERE id_commande_vente = p_id;
    RETURN total;
END;
$$ LANGUAGE plpgsql;

-- Vérifier le stock disponible
CREATE OR REPLACE FUNCTION fn_stock_disponible(p_id_produit INT, p_id_depot INT)
RETURNS INT AS $$
DECLARE
    qte INT;
BEGIN
    SELECT COALESCE(quantite, 0) INTO qte
    FROM tb_stock
    WHERE id_produit = p_id_produit AND id_depot = p_id_depot;
    RETURN COALESCE(qte, 0);
END;
$$ LANGUAGE plpgsql;


-- =============================================================
-- 8. PROCÉDURES STOCKÉES
-- =============================================================

-- Enregistrer une réception et mettre à jour le stock
CREATE OR REPLACE PROCEDURE proc_enregistrer_reception(
    p_id_commande_achat INT,
    p_id_utilisateur    INT,
    p_id_depot          INT,
    p_notes             TEXT DEFAULT NULL
)
LANGUAGE plpgsql AS $$
DECLARE
    v_numero    VARCHAR;
    v_id_recep  INT;
BEGIN
    v_numero := fn_generer_numero('REC-');

    INSERT INTO tb_reception(id_commande_achat, id_utilisateur, id_depot, numero_reception, notes)
    VALUES (p_id_commande_achat, p_id_utilisateur, p_id_depot, v_numero, p_notes)
    RETURNING id_reception INTO v_id_recep;

    -- Copier les lignes commande vers lignes réception
    INSERT INTO tb_ligne_reception(id_reception, id_produit, quantite_recue)
    SELECT v_id_recep, id_produit, quantite_commandee
    FROM tb_ligne_commande_achat
    WHERE id_commande_achat = p_id_commande_achat;

    -- Mettre à jour le statut commande
    UPDATE tb_commande_achat SET statut = 'reçue', date_modification = NOW()
    WHERE id_commande_achat = p_id_commande_achat;

    RAISE NOTICE 'Réception % créée avec succès.', v_numero;
END;
$$;

-- Enregistrer une vente complète
CREATE OR REPLACE PROCEDURE proc_enregistrer_vente(
    p_id_commande_vente INT,
    p_id_utilisateur    INT,
    p_id_depot          INT,
    p_notes             TEXT DEFAULT NULL
)
LANGUAGE plpgsql AS $$
DECLARE
    v_numero    VARCHAR;
    v_id_livr   INT;
    v_ligne     RECORD;
    v_stock     INT;
BEGIN
    -- Vérifier le stock pour chaque ligne
    FOR v_ligne IN
        SELECT id_produit, quantite FROM tb_ligne_commande_vente
        WHERE id_commande_vente = p_id_commande_vente
    LOOP
        v_stock := fn_stock_disponible(v_ligne.id_produit, p_id_depot);
        IF v_stock < v_ligne.quantite THEN
            RAISE EXCEPTION 'Stock insuffisant pour le produit ID % (disponible: %, demandé: %)',
                v_ligne.id_produit, v_stock, v_ligne.quantite;
        END IF;
    END LOOP;

    v_numero := fn_generer_numero('LIV-');

    INSERT INTO tb_livraison(id_commande_vente, id_utilisateur, id_depot, numero_livraison, notes)
    VALUES (p_id_commande_vente, p_id_utilisateur, p_id_depot, v_numero, p_notes)
    RETURNING id_livraison INTO v_id_livr;

    -- Copier lignes commande vers lignes livraison
    INSERT INTO tb_ligne_livraison(id_livraison, id_produit, quantite_livree)
    SELECT v_id_livr, id_produit, quantite
    FROM tb_ligne_commande_vente
    WHERE id_commande_vente = p_id_commande_vente;

    -- Mettre à jour le statut commande
    UPDATE tb_commande_vente SET statut = 'livrée', date_modification = NOW()
    WHERE id_commande_vente = p_id_commande_vente;

    RAISE NOTICE 'Livraison % créée avec succès.', v_numero;
END;
$$;

-- Enregistrer un paiement client et mettre à jour statut facture
CREATE OR REPLACE PROCEDURE proc_enregistrer_paiement(
    p_id_facture    INT,
    p_id_utilisateur INT,
    p_montant       NUMERIC,
    p_mode          VARCHAR,
    p_reference     VARCHAR DEFAULT NULL,
    p_notes         TEXT    DEFAULT NULL
)
LANGUAGE plpgsql AS $$
DECLARE
    v_ttc       NUMERIC;
    v_deja_paye NUMERIC;
    v_restant   NUMERIC;
BEGIN
    SELECT montant_ttc INTO v_ttc FROM tb_facture_client WHERE id_facture_client = p_id_facture;
    SELECT COALESCE(SUM(montant), 0) INTO v_deja_paye FROM tb_paiement WHERE id_facture_client = p_id_facture;
    v_restant := v_ttc - v_deja_paye;

    IF p_montant > v_restant THEN
        RAISE EXCEPTION 'Montant payé (%) dépasse le restant dû (%).', p_montant, v_restant;
    END IF;

    INSERT INTO tb_paiement(id_facture_client, id_utilisateur, montant, mode_paiement, reference, notes)
    VALUES (p_id_facture, p_id_utilisateur, p_montant, p_mode, p_reference, p_notes);

    -- Mettre à jour statut paiement facture
    IF (v_deja_paye + p_montant) >= v_ttc THEN
        UPDATE tb_facture_client SET statut_paiement = 'payée', date_modification = NOW()
        WHERE id_facture_client = p_id_facture;
    ELSE
        UPDATE tb_facture_client SET statut_paiement = 'partielle', date_modification = NOW()
        WHERE id_facture_client = p_id_facture;
    END IF;

    RAISE NOTICE 'Paiement enregistré avec succès.';
END;
$$;

-- Valider un retour et remettre en stock
CREATE OR REPLACE PROCEDURE proc_valider_retour(
    p_id_retour     INT,
    p_id_utilisateur INT
)
LANGUAGE plpgsql AS $$
DECLARE
    v_ligne RECORD;
    v_depot INT;
BEGIN
    SELECT id_depot INTO v_depot FROM tb_retour WHERE id_retour = p_id_retour;

    FOR v_ligne IN
        SELECT id_produit, quantite_retournee FROM tb_ligne_retour WHERE id_retour = p_id_retour
    LOOP
        UPDATE tb_stock
        SET quantite = quantite + v_ligne.quantite_retournee, date_maj = NOW()
        WHERE id_produit = v_ligne.id_produit AND id_depot = v_depot;

        IF NOT FOUND THEN
            INSERT INTO tb_stock(id_produit, id_depot, quantite)
            VALUES (v_ligne.id_produit, v_depot, v_ligne.quantite_retournee);
        END IF;
    END LOOP;

    UPDATE tb_retour SET statut = 'validé' WHERE id_retour = p_id_retour;
    RAISE NOTICE 'Retour % validé, stock mis à jour.', p_id_retour;
END;
$$;


-- =============================================================
-- 9. FONCTIONS TRIGGER
-- =============================================================

-- 9.1 Mise à jour stock après réception (entrée)
CREATE OR REPLACE FUNCTION fn_tg_maj_stock_entree()
RETURNS TRIGGER AS $$
BEGIN
    UPDATE tb_stock
    SET quantite = quantite + NEW.quantite_recue, date_maj = NOW()
    WHERE id_produit = NEW.id_produit
      AND id_depot = (SELECT id_depot FROM tb_reception WHERE id_reception = NEW.id_reception);

    IF NOT FOUND THEN
        INSERT INTO tb_stock(id_produit, id_depot, quantite)
        VALUES (
            NEW.id_produit,
            (SELECT id_depot FROM tb_reception WHERE id_reception = NEW.id_reception),
            NEW.quantite_recue
        );
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_maj_stock_entree
AFTER INSERT ON tb_ligne_reception
FOR EACH ROW EXECUTE FUNCTION fn_tg_maj_stock_entree();

-- 9.2 Mise à jour stock après livraison (sortie)
CREATE OR REPLACE FUNCTION fn_tg_maj_stock_sortie()
RETURNS TRIGGER AS $$
BEGIN
    UPDATE tb_stock
    SET quantite = quantite - NEW.quantite_livree, date_maj = NOW()
    WHERE id_produit = NEW.id_produit
      AND id_depot = (SELECT id_depot FROM tb_livraison WHERE id_livraison = NEW.id_livraison);

    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_maj_stock_sortie
AFTER INSERT ON tb_ligne_livraison
FOR EACH ROW EXECUTE FUNCTION fn_tg_maj_stock_sortie();

-- 9.3 Calcul automatique montant_ligne commande achat
CREATE OR REPLACE FUNCTION fn_tg_calcul_montant_achat()
RETURNS TRIGGER AS $$
BEGIN
    NEW.montant_ligne := NEW.quantite_commandee * NEW.prix_unitaire * (1 + NEW.tva / 100);
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_calcul_montant_achat
BEFORE INSERT OR UPDATE ON tb_ligne_commande_achat
FOR EACH ROW EXECUTE FUNCTION fn_tg_calcul_montant_achat();

-- 9.4 Calcul automatique montant_ligne commande vente
CREATE OR REPLACE FUNCTION fn_tg_calcul_montant_vente()
RETURNS TRIGGER AS $$
BEGIN
    NEW.montant_ligne := NEW.quantite * NEW.prix_unitaire * (1 + NEW.tva / 100) * (1 - NEW.remise_ligne / 100);
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_calcul_montant_vente
BEFORE INSERT OR UPDATE ON tb_ligne_commande_vente
FOR EACH ROW EXECUTE FUNCTION fn_tg_calcul_montant_vente();

-- 9.5 Mise à jour total commande achat
CREATE OR REPLACE FUNCTION fn_tg_total_commande_achat()
RETURNS TRIGGER AS $$
BEGIN
    UPDATE tb_commande_achat
    SET montant_total = fn_calcul_total_commande_achat(
        COALESCE(NEW.id_commande_achat, OLD.id_commande_achat)
    ),
    date_modification = NOW()
    WHERE id_commande_achat = COALESCE(NEW.id_commande_achat, OLD.id_commande_achat);
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_total_commande_achat
AFTER INSERT OR UPDATE OR DELETE ON tb_ligne_commande_achat
FOR EACH ROW EXECUTE FUNCTION fn_tg_total_commande_achat();

-- 9.6 Mise à jour total commande vente
CREATE OR REPLACE FUNCTION fn_tg_total_commande_vente()
RETURNS TRIGGER AS $$
BEGIN
    UPDATE tb_commande_vente
    SET montant_total = fn_calcul_total_commande_vente(
        COALESCE(NEW.id_commande_vente, OLD.id_commande_vente)
    ),
    date_modification = NOW()
    WHERE id_commande_vente = COALESCE(NEW.id_commande_vente, OLD.id_commande_vente);
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_total_commande_vente
AFTER INSERT OR UPDATE OR DELETE ON tb_ligne_commande_vente
FOR EACH ROW EXECUTE FUNCTION fn_tg_total_commande_vente();

-- 9.7 Journal automatique des modifications (UPDATE)
CREATE OR REPLACE FUNCTION fn_tg_journal_update()
RETURNS TRIGGER AS $$
BEGIN
    INSERT INTO tb_journal_xml(table_concernee, action, id_enregistrement, anciennes_valeurs, nouvelles_valeurs)
    VALUES (TG_TABLE_NAME, 'UPDATE', OLD.id_produit,
            ROW(OLD)::TEXT, ROW(NEW)::TEXT);
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- 9.8 Journal automatique des suppressions (DELETE)
CREATE OR REPLACE FUNCTION fn_tg_journal_delete()
RETURNS TRIGGER AS $$
DECLARE
    v_id INT;
BEGIN
    -- Récupérer l'id dynamiquement selon la table
    EXECUTE format('SELECT ($1).%I', 'id_' || REPLACE(TG_TABLE_NAME, 'tb_', ''))
    INTO v_id USING OLD;

    INSERT INTO tb_journal_xml(table_concernee, action, id_enregistrement, anciennes_valeurs)
    VALUES (TG_TABLE_NAME, 'DELETE', COALESCE(v_id, 0), ROW(OLD)::TEXT);
    RETURN OLD;
END;
$$ LANGUAGE plpgsql;

-- Appliquer les triggers de journal sur les tables principales
CREATE TRIGGER tg_journal_update_produit
AFTER UPDATE ON tb_produit
FOR EACH ROW EXECUTE FUNCTION fn_tg_journal_update();

CREATE TRIGGER tg_journal_delete_produit
BEFORE DELETE ON tb_produit
FOR EACH ROW EXECUTE FUNCTION fn_tg_journal_delete();

CREATE TRIGGER tg_journal_delete_fournisseur
BEFORE DELETE ON tb_fournisseur
FOR EACH ROW EXECUTE FUNCTION fn_tg_journal_delete();

CREATE TRIGGER tg_journal_delete_client
BEFORE DELETE ON tb_client
FOR EACH ROW EXECUTE FUNCTION fn_tg_journal_delete();

CREATE TRIGGER tg_journal_delete_utilisateur
BEFORE DELETE ON tb_utilisateur
FOR EACH ROW EXECUTE FUNCTION fn_tg_journal_delete();

CREATE TRIGGER tg_journal_delete_commande_achat
BEFORE DELETE ON tb_commande_achat
FOR EACH ROW EXECUTE FUNCTION fn_tg_journal_delete();

CREATE TRIGGER tg_journal_delete_commande_vente
BEFORE DELETE ON tb_commande_vente
FOR EACH ROW EXECUTE FUNCTION fn_tg_journal_delete();

-- 9.9 Alerte stock minimum
CREATE OR REPLACE FUNCTION fn_tg_alerte_stock_min()
RETURNS TRIGGER AS $$
DECLARE
    v_stock_min INT;
BEGIN
    SELECT stock_min INTO v_stock_min FROM tb_produit WHERE id_produit = NEW.id_produit;
    IF NEW.quantite < v_stock_min THEN
        RAISE WARNING 'ALERTE STOCK: Le produit ID % est en dessous du stock minimum (% < %).',
            NEW.id_produit, NEW.quantite, v_stock_min;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER tg_alerte_stock_min
AFTER UPDATE ON tb_stock
FOR EACH ROW EXECUTE FUNCTION fn_tg_alerte_stock_min();


-- =============================================================
-- 10. VUES
-- =============================================================

-- Vue stock complet avec infos produit et dépôt
CREATE OR REPLACE VIEW v_stock_complet AS
SELECT
    s.id_stock,
    p.code_produit,
    p.nom_produit,
    p.unite_mesure,
    p.stock_min,
    p.stock_max,
    d.nom_depot,
    s.quantite,
    CASE
        WHEN s.quantite <= 0 THEN 'rupture'
        WHEN s.quantite < p.stock_min THEN 'critique'
        WHEN s.quantite <= p.stock_min * 1.5 THEN 'faible'
        ELSE 'normal'
    END AS etat_stock,
    s.date_maj
FROM tb_stock s
JOIN tb_produit p ON s.id_produit = p.id_produit
JOIN tb_depot d ON s.id_depot = d.id_depot;

-- Vue commandes achat avec fournisseur
CREATE OR REPLACE VIEW v_commandes_achat AS
SELECT
    ca.id_commande_achat,
    ca.numero_commande,
    f.nom_fournisseur,
    u.nom || ' ' || u.prenom AS agent,
    ca.date_commande,
    ca.date_livraison_prevue,
    ca.statut,
    ca.montant_total,
    ca.notes
FROM tb_commande_achat ca
JOIN tb_fournisseur f ON ca.id_fournisseur = f.id_fournisseur
JOIN tb_utilisateur u ON ca.id_utilisateur = u.id_utilisateur;

-- Vue commandes vente avec client
CREATE OR REPLACE VIEW v_commandes_vente AS
SELECT
    cv.id_commande_vente,
    cv.numero_commande,
    c.nom_client,
    u.nom || ' ' || u.prenom AS agent,
    cv.date_commande,
    cv.date_livraison_prevue,
    cv.statut,
    cv.montant_total,
    cv.remise,
    cv.notes
FROM tb_commande_vente cv
JOIN tb_client c ON cv.id_client = c.id_client
JOIN tb_utilisateur u ON cv.id_utilisateur = u.id_utilisateur;

-- Vue factures clients impayées
CREATE OR REPLACE VIEW v_factures_impayees AS
SELECT
    fc.id_facture_client,
    fc.numero_facture,
    c.nom_client,
    fc.date_facture,
    fc.date_echeance,
    fc.montant_ttc,
    COALESCE((SELECT SUM(p.montant) FROM tb_paiement p WHERE p.id_facture_client = fc.id_facture_client), 0) AS montant_paye,
    fc.montant_ttc - COALESCE((SELECT SUM(p.montant) FROM tb_paiement p WHERE p.id_facture_client = fc.id_facture_client), 0) AS restant_du,
    fc.statut_paiement,
    CASE WHEN fc.date_echeance < CURRENT_DATE AND fc.statut_paiement != 'payée' THEN TRUE ELSE FALSE END AS en_retard
FROM tb_facture_client fc
JOIN tb_client c ON fc.id_client = c.id_client
WHERE fc.statut_paiement != 'payée';

-- Vue utilisateurs avec rôle et groupe
CREATE OR REPLACE VIEW v_utilisateurs AS
SELECT
    u.id_utilisateur,
    u.nom,
    u.prenom,
    u.email,
    u.login,
    r.nom_role,
    g.nom_groupe,
    u.actif,
    u.derniere_connexion
FROM tb_utilisateur u
JOIN tb_role r ON u.id_role = r.id_role
JOIN tb_groupe g ON u.id_groupe = g.id_groupe;

-- Vue journal des opérations
CREATE OR REPLACE VIEW v_journal AS
SELECT
    j.id_journal,
    j.table_concernee,
    j.action,
    j.id_enregistrement,
    u.nom || ' ' || u.prenom AS operateur,
    j.date_operation,
    j.fichier_xml
FROM tb_journal_xml j
LEFT JOIN tb_utilisateur u ON j.id_utilisateur = u.id_utilisateur
ORDER BY j.date_operation DESC;


-- =============================================================
-- 11. DONNÉES INITIALES
-- =============================================================

-- Groupes
INSERT INTO tb_groupe(code_groupe, nom_groupe, description) VALUES
('ADMIN',          'Administrateurs',       'Accès complet au système'),
('APPRO',          'Approvisionnement',     'Gestion des achats et fournisseurs'),
('VENTES',         'Ventes',                'Gestion des ventes et clients'),
('STRUCTURE',      'Structure Globale',     'Gestion des produits et stocks'),
('CONSULTATION',   'Consultation',          'Accès lecture seule');

-- Rôles
INSERT INTO tb_role(code_role, nom_role, description) VALUES
('SUPERADMIN',     'Super Administrateur',  'Tous les droits'),
('ADMIN',          'Administrateur',        'Administration du système'),
('AGENT_APPRO',    'Agent Approvisionnement','Gestion approvisionnement'),
('AGENT_VENTE',    'Agent de Vente',        'Gestion des ventes'),
('GESTIONNAIRE',   'Gestionnaire Stock',    'Gestion des stocks'),
('CONSULTANT',     'Consultant',            'Lecture seule');

-- Permissions
INSERT INTO tb_permission(code_permission, nom_permission, module) VALUES
('APPRO_LIRE',     'Lire approvisionnement',  'approvisionnement'),
('APPRO_ECRIRE',   'Écrire approvisionnement','approvisionnement'),
('APPRO_SUPPRIMER','Supprimer approvisionnement','approvisionnement'),
('VENTE_LIRE',     'Lire ventes',             'ventes'),
('VENTE_ECRIRE',   'Écrire ventes',           'ventes'),
('VENTE_SUPPRIMER','Supprimer ventes',        'ventes'),
('STOCK_LIRE',     'Lire stock',              'structure'),
('STOCK_ECRIRE',   'Écrire stock',            'structure'),
('STOCK_SUPPRIMER','Supprimer stock',         'structure'),
('USER_LIRE',      'Lire utilisateurs',       'utilisateurs'),
('USER_ECRIRE',    'Écrire utilisateurs',     'utilisateurs'),
('USER_SUPPRIMER', 'Supprimer utilisateurs',  'utilisateurs');

-- Dépôt principal
INSERT INTO tb_depot(code_depot, nom_depot, adresse) VALUES
('DEP-PRINCIPAL', 'Dépôt Principal', 'Siège social');

-- Utilisateur administrateur par défaut (mot de passe: Admin1234!)
INSERT INTO tb_utilisateur(id_groupe, id_role, nom, prenom, email, login, mot_de_passe)
VALUES (
    (SELECT id_groupe FROM tb_groupe WHERE code_groupe = 'ADMIN'),
    (SELECT id_role   FROM tb_role   WHERE code_role   = 'SUPERADMIN'),
    'Administrateur', 'Système',
    'admin@gestion-stock.local',
    'admin',
    crypt('Admin1234!', gen_salt('bf'))
);
-- ═══════════════════════════════════════════════════════════════════════════
-- TABLES SUPPLÉMENTAIRES (Kaelios SMS v2)
-- ═══════════════════════════════════════════════════════════════════════════

-- Paiements fournisseurs (nouveau)
CREATE TABLE IF NOT EXISTS tb_paiement_fournisseur (
    id_paiement_fourn   SERIAL PRIMARY KEY,
    id_facture_fourn    INT NOT NULL REFERENCES tb_facture_fournisseur(id_facture_fourn),
    id_utilisateur      INT NOT NULL REFERENCES tb_utilisateur(id_utilisateur),
    montant             NUMERIC(15,2) NOT NULL,
    mode_paiement       VARCHAR(50) NOT NULL DEFAULT 'espèces',
    reference           VARCHAR(100),
    notes               TEXT,
    date_paiement       TIMESTAMP DEFAULT NOW()
);

-- Paiements clients
-- CREATE TABLE IF NOT EXISTS tb_paiement_client (
--     id_paiement_client  SERIAL PRIMARY KEY,
--     id_facture_client   INT NOT NULL REFERENCES tb_facture_client(id_facture_client),
--     id_utilisateur      INT NOT NULL REFERENCES tb_utilisateur(id_utilisateur),
--     montant             NUMERIC(15,2) NOT NULL,
--     mode_paiement       VARCHAR(50) NOT NULL DEFAULT 'espèces',
--     reference           VARCHAR(100),
--     notes               TEXT,
--     date_paiement       TIMESTAMP DEFAULT NOW()
-- );

-- Ajouter colonnes manquantes si elles n'existent pas
ALTER TABLE tb_facture_fournisseur ADD COLUMN IF NOT EXISTS montant_paye NUMERIC(15,2) DEFAULT 0;
ALTER TABLE tb_facture_fournisseur ADD COLUMN IF NOT EXISTS statut_paiement VARCHAR(20) DEFAULT 'impayée';
ALTER TABLE tb_facture_client ADD COLUMN IF NOT EXISTS statut_paiement VARCHAR(20) DEFAULT 'impayée';
ALTER TABLE tb_utilisateur ADD COLUMN IF NOT EXISTS derniere_connexion TIMESTAMP;
ALTER TABLE tb_utilisateur ADD COLUMN IF NOT EXISTS telephone VARCHAR(20);

-- Catégorie client
CREATE TABLE IF NOT EXISTS tb_categorie_client (
    id_categorie_client SERIAL PRIMARY KEY,
    nom_categorie       VARCHAR(100) NOT NULL,
    description         TEXT,
    remise_defaut       NUMERIC(5,2) DEFAULT 0,
    date_creation       TIMESTAMP DEFAULT NOW()
);

-- Ajouter colonne id_categorie_client dans tb_client si manquante
ALTER TABLE tb_client ADD COLUMN IF NOT EXISTS id_categorie_client INT REFERENCES tb_categorie_client(id_categorie_client);

-- Données initiales : superadmin par défaut (password: Admin2024!)
INSERT INTO tb_utilisateur (nom, prenom, login, mot_de_passe, actif)
VALUES ('Admin', 'Super', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', true)
ON CONFLICT (login) DO NOTHING;

-- Permission records
INSERT INTO tb_permission (code_permission, nom_permission) VALUES
  ('APPRO_LIRE','Approvisionnement: Lire'),('APPRO_ECRIRE','Approvisionnement: Écrire'),('APPRO_SUPPRIMER','Approvisionnement: Supprimer'),
  ('VENTE_LIRE','Ventes: Lire'),('VENTE_ECRIRE','Ventes: Écrire'),('VENTE_SUPPRIMER','Ventes: Supprimer'),
  ('STOCK_LIRE','Stock: Lire'),('STOCK_ECRIRE','Stock: Écrire'),('STOCK_SUPPRIMER','Stock: Supprimer')
ON CONFLICT (code_permission) DO NOTHING;

-- Rôle SUPERADMIN par défaut
INSERT INTO tb_role (code_role, nom_role, description)
VALUES ('SUPERADMIN','Super Administrateur','Accès total à toutes les fonctionnalités')
ON CONFLICT (code_role) DO NOTHING;

-- Associer le superadmin au rôle
UPDATE tb_utilisateur u SET id_role = r.id_role
FROM tb_role r WHERE r.code_role='SUPERADMIN' AND u.login='admin' AND u.id_role IS NULL;
