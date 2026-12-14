-- =============================================================================
-- TP Préparation Examen – Décembre 2026
-- Coopérative de livraison à moto – Antananarivo
--
-- Binôme : NJATOSOA Abrahama Mavana (4792)
--          ANDRYRAKOTO Diary Messi (ETU005068)
--
-- SGBD   : MySQL 8
-- Fichier: create_tables.sql
-- Usage  : mysql -u root -p < create_tables.sql
-- =============================================================================

CREATE DATABASE IF NOT EXISTS moto
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE moto;

-- Suppression dans l'ordre inverse des dépendances (script rejouable)
DROP TABLE IF EXISTS parametres_salaire;
DROP TABLE IF EXISTS pannes;
DROP TABLE IF EXISTS tournees;
DROP TABLE IF EXISTS distances;
DROP TABLE IF EXISTS zones;
DROP TABLE IF EXISTS depots;
DROP TABLE IF EXISTS livreurs;
DROP TABLE IF EXISTS motos;

-- -----------------------------------------------------------------------------
-- Motos de la coopérative
-- -----------------------------------------------------------------------------
CREATE TABLE motos (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(20)  NOT NULL,
    marque          VARCHAR(50)  NOT NULL,
    modele          VARCHAR(50)  NOT NULL,

    CONSTRAINT uq_motos_immatriculation UNIQUE (immatriculation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Livreurs
-- -----------------------------------------------------------------------------
CREATE TABLE livreurs (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nom       VARCHAR(100) NOT NULL,
    prenom    VARCHAR(100) NOT NULL,
    telephone VARCHAR(20)  NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Dépôts (points de départ et de retour des tournées)
-- -----------------------------------------------------------------------------
CREATE TABLE depots (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    nom     VARCHAR(100) NOT NULL,
    adresse VARCHAR(255) NULL,

    CONSTRAINT uq_depots_nom UNIQUE (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Zones de livraison
-- -----------------------------------------------------------------------------
CREATE TABLE zones (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,

    CONSTRAINT uq_zones_nom UNIQUE (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Distance connue à l'avance pour chaque couple (dépôt de départ, zone)
-- distance_km = distance totale de la tournée (aller vers la zone + retour)
-- -----------------------------------------------------------------------------
CREATE TABLE distances (
    depot_id    INT          NOT NULL,
    zone_id     INT          NOT NULL,
    distance_km DECIMAL(6,2) NOT NULL,

    PRIMARY KEY (depot_id, zone_id),
    CONSTRAINT chk_distances_km CHECK (distance_km > 0),
    CONSTRAINT fk_distances_depot FOREIGN KEY (depot_id) REFERENCES depots (id),
    CONSTRAINT fk_distances_zone  FOREIGN KEY (zone_id)  REFERENCES zones (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Tournées
--   - un livreur peut changer de moto d'un jour à l'autre, jamais en cours de
--     tournée (contrôle applicatif / règle métier) ;
--   - la fin doit être postérieure au début (CHECK) ;
--   - le couple (dépôt, zone) doit exister dans distances (FK composite).
-- -----------------------------------------------------------------------------
CREATE TABLE tournees (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    debut     DATETIME     NOT NULL,
    fin       DATETIME     NOT NULL,
    recette   DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    carburant DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    moto_id   INT          NOT NULL,
    livreur_id INT         NOT NULL,
    depot_id  INT          NOT NULL,
    zone_id   INT          NOT NULL,

    CONSTRAINT chk_tournees_dates    CHECK (fin > debut),
    CONSTRAINT chk_tournees_montants CHECK (recette >= 0 AND carburant >= 0),
    CONSTRAINT fk_tournees_moto     FOREIGN KEY (moto_id)    REFERENCES motos (id),
    CONSTRAINT fk_tournees_livreur  FOREIGN KEY (livreur_id) REFERENCES livreurs (id),
    CONSTRAINT fk_tournees_distance FOREIGN KEY (depot_id, zone_id)
        REFERENCES distances (depot_id, zone_id),

    INDEX idx_tournees_debut (debut),
    INDEX idx_tournees_moto_debut (moto_id, debut),
    INDEX idx_tournees_livreur_debut (livreur_id, debut)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Pannes de moto
--   fin NULL = panne encore en cours
-- -----------------------------------------------------------------------------
CREATE TABLE pannes (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    moto_id INT          NOT NULL,
    debut   DATETIME     NOT NULL,
    fin     DATETIME     NULL,
    motif   VARCHAR(255) NULL,

    CONSTRAINT chk_pannes_dates CHECK (fin IS NULL OR fin > debut),
    CONSTRAINT fk_pannes_moto FOREIGN KEY (moto_id) REFERENCES motos (id),

    INDEX idx_pannes_moto_dates (moto_id, debut, fin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Paramètres du salaire des livreurs (historisés)
--   - versement_minimum : seuil du versement journalier par moto
--   - taux_superieur   : ex. 0.2500 = 25 % si versement >= minimum
--   - taux_inferieur   : ex. 0.0800 =  8 % si versement <  minimum
--   - date_application : date à partir de laquelle ces paramètres s'appliquent
--
-- L'historique garantit que les anciens salaires restent corrects après une
-- modification des pourcentages.
-- -----------------------------------------------------------------------------
CREATE TABLE parametres_salaire (
    id                 INT AUTO_INCREMENT PRIMARY KEY,
    date_application   DATE          NOT NULL,
    versement_minimum  DECIMAL(12,2) NOT NULL,
    taux_superieur     DECIMAL(5,4)  NOT NULL DEFAULT 0.2500,
    taux_inferieur     DECIMAL(5,4)  NOT NULL DEFAULT 0.0800,

    CONSTRAINT uq_parametres_salaire_date UNIQUE (date_application),
    CONSTRAINT chk_parametres_salaire_min  CHECK (versement_minimum >= 0),
    CONSTRAINT chk_parametres_salaire_taux CHECK (
        taux_superieur BETWEEN 0 AND 1
        AND taux_inferieur BETWEEN 0 AND 1
    )
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
