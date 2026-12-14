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
