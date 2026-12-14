-- =============================================================================
-- TP Préparation Examen – Décembre 2026
-- Coopérative de livraison à moto – Antananarivo
--
-- Binôme : NJATOSOA Abrahama Mavana (4792)
--          ANDRYRAKOTO Diary Messi (ETU005068)
--
-- SGBD   : MySQL 8
-- Fichier: requetes.sql
-- Usage  : mysql -u root -p < requetes.sql
--          (exécuter create_tables.sql et insert_data.sql avant)
--
-- Rappel : bénéfice d'une tournée = recette - carburant
-- =============================================================================

USE moto;

-- =============================================================================
-- 1. LISTE PAR JOUR DES MOTOS ET DU LIVREUR CORRESPONDANT
--    a. kilomètres effectués   b. montant recette   c. montant carburant
-- =============================================================================
SELECT
    DATE(t.debut)                       AS jour,
    m.immatriculation                   AS moto,
    CONCAT(l.prenom, ' ', l.nom)         AS livreur,
    ROUND(SUM(d.distance_km), 2)         AS km_effectues,        -- a.
    SUM(t.recette)                      AS montant_recette,     -- b.
    SUM(t.carburant)                    AS montant_carburant    -- c.
FROM tournees t
JOIN motos    m ON m.id = t.moto_id
JOIN livreurs l ON l.id = t.livreur_id
JOIN distances d
    ON d.depot_id = t.depot_id
   AND d.zone_id  = t.zone_id
GROUP BY DATE(t.debut), m.id, m.immatriculation, l.id, l.prenom, l.nom
ORDER BY jour, m.immatriculation;

-- =============================================================================
-- 2. TOTAL DU MONTANT BÉNÉFICE PAR MOTO
-- =============================================================================
SELECT
    m.immatriculation                               AS moto,
    SUM(t.recette - t.carburant)                     AS benefice_total
FROM tournees t
JOIN motos m ON m.id = t.moto_id
GROUP BY m.id, m.immatriculation
ORDER BY benefice_total DESC;

-- =============================================================================
-- 3. TOTAL DU MONTANT BÉNÉFICE PAR JOUR
-- =============================================================================
SELECT
    DATE(t.debut)                   AS jour,
    SUM(t.recette - t.carburant)     AS benefice_journalier
FROM tournees t
GROUP BY DATE(t.debut)
ORDER BY jour;

-- =============================================================================
-- 4. TOURNÉES LES PLUS RENTABLES PAR JOUR
--    RANK() : en cas d'égalité, toutes les tournées ex æquo sont affichées.
-- =============================================================================
WITH rentabilite AS (
    SELECT
        t.id,
        DATE(t.debut)                                   AS jour,
        t.moto_id,
        t.livreur_id,
        (t.recette - t.carburant)                        AS benefice,
        RANK() OVER (
            PARTITION BY DATE(t.debut)
            ORDER BY (t.recette - t.carburant) DESC
        )                                               AS rang
    FROM tournees t
)
SELECT
    r.jour,
    r.id                                AS tournee_id,
    m.immatriculation                   AS moto,
    CONCAT(l.prenom, ' ', l.nom)         AS livreur,
    r.benefice
FROM rentabilite r
JOIN motos    m ON m.id = r.moto_id
JOIN livreurs l ON l.id = r.livreur_id
WHERE r.rang = 1
ORDER BY r.jour, r.benefice DESC;

-- =============================================================================
-- 2. PANNES ET DISPONIBILITÉ
-- =============================================================================

-- =============================================================================
-- 2.1 MOTOS DISPONIBLES À UNE DATE DONNÉE (non en panne à cette date)
--     Modifier @date_recherche selon le besoin.
-- =============================================================================
SET @date_recherche = '2026-11-03';

SELECT
    m.id,
    m.immatriculation,
    m.marque,
    m.modele
FROM motos m
WHERE NOT EXISTS (
    SELECT 1
    FROM pannes p
    WHERE p.moto_id = m.id
      AND DATE(@date_recherche) BETWEEN DATE(p.debut)
                                   AND DATE(COALESCE(p.fin, CURDATE()))
)
ORDER BY m.immatriculation;

-- =============================================================================
-- 2.2 TAUX DE PANNES PAR MOIS ET PAR MOTO, EN POURCENTAGE
--     Base : 25 jours de travail par mois.
--     Une panne à cheval sur deux mois est découpée mois par mois.
--     Vérification à la main (moto 1, panne du 28/10 au 05/11) :
--        octobre : 28, 29, 30, 31        = 4 jours  → 4 / 25  * 100 = 16 %
--        novembre: 01, 02, 03, 04, 05    = 5 jours  → 5 / 25  * 100 = 20 %
-- =============================================================================
WITH RECURSIVE mois AS (
    SELECT DATE_FORMAT((SELECT MIN(debut) FROM pannes), '%Y-%m-01') AS debut_mois
    WHERE EXISTS (SELECT 1 FROM pannes)

    UNION ALL

    SELECT DATE_ADD(m.debut_mois, INTERVAL 1 MONTH)
    FROM mois m
    WHERE m.debut_mois < (
        SELECT DATE_FORMAT(MAX(COALESCE(fin, CURDATE())), '%Y-%m-01')
        FROM pannes
    )
),
periodes AS (
    SELECT
        p.moto_id,
        m.debut_mois,
        GREATEST(DATE(p.debut), m.debut_mois)                            AS jour_debut,
        LEAST(DATE(COALESCE(p.fin, CURDATE())), LAST_DAY(m.debut_mois))   AS jour_fin
    FROM pannes p
    JOIN mois m
        ON DATE(p.debut) <= LAST_DAY(m.debut_mois)
       AND DATE(COALESCE(p.fin, CURDATE())) >= m.debut_mois
)
SELECT
    mot.immatriculation                                                 AS moto,
    DATE_FORMAT(m.debut_mois, '%Y-%m')                                   AS mois,
    COALESCE(SUM(DATEDIFF(pe.jour_fin, pe.jour_debut) + 1), 0)           AS jours_panne,
    ROUND(
        COALESCE(SUM(DATEDIFF(pe.jour_fin, pe.jour_debut) + 1), 0)
        / 25 * 100,
        2
    )                                                                   AS taux_panne_pct
FROM mois m
CROSS JOIN motos mot
LEFT JOIN periodes pe
       ON pe.moto_id = mot.id
      AND pe.debut_mois = m.debut_mois
GROUP BY m.debut_mois, mot.id, mot.immatriculation
ORDER BY mois, moto;

-- =============================================================================
-- 3. SALAIRE DES LIVREURS
-- =============================================================================

-- =============================================================================
-- 3.0 HISTORIQUE DES PARAMÈTRES (25 % / 8 % puis 20 % / 10 %)
-- =============================================================================
SELECT
    id,
    date_application,
    versement_minimum,
    ROUND(taux_superieur * 100, 2) AS pourcentage_si_superieur,
    ROUND(taux_inferieur * 100, 2) AS pourcentage_si_inferieur
FROM parametres_salaire
ORDER BY date_application;

-- =============================================================================
-- 3.1 SALAIRE JOURNALIER DE CHAQUE LIVREUR
--     versement = total des recettes de la moto pour la journée
--     (on suppose qu'une moto a un seul livreur par jour)
--     salaire   = versement * 25 % si versement >= minimum, sinon 8 %
--     (les taux affichés sont ceux en vigueur à la date de la tournée,
--      donc une modification des paramètres ne change pas les anciens salaires)
-- =============================================================================
WITH recettes_journalieres AS (
    SELECT
        DATE(t.debut)       AS jour,
        t.livreur_id,
        t.moto_id,
        SUM(t.recette)      AS versement
    FROM tournees t
    GROUP BY DATE(t.debut), t.livreur_id, t.moto_id
),
parametre_applique AS (
    SELECT
        rj.jour,
        rj.livreur_id,
        rj.moto_id,
        rj.versement,
        (
            SELECT ps.id
            FROM parametres_salaire ps
            WHERE ps.date_application <= rj.jour
            ORDER BY ps.date_application DESC
            LIMIT 1
        )                   AS parametre_id
    FROM recettes_journalieres rj
)
SELECT
    pa.jour,
    l.nom,
    l.prenom,
    m.immatriculation                       AS moto,
    pa.versement,
    ps.versement_minimum,
    ROUND(ps.taux_superieur * 100, 2)        AS pct_si_superieur,
    ROUND(ps.taux_inferieur * 100, 2)        AS pct_si_inferieur,
    ROUND(
        pa.versement * IF(
            pa.versement >= ps.versement_minimum,
            ps.taux_superieur,
            ps.taux_inferieur
        ),
        2
    )                                       AS salaire_journalier
FROM parametre_applique pa
JOIN parametres_salaire ps ON ps.id = pa.parametre_id
JOIN livreurs l            ON l.id = pa.livreur_id
JOIN motos    m            ON m.id = pa.moto_id
ORDER BY pa.jour, l.nom, l.prenom;

-- =============================================================================
-- 3.2 TOTAL DES SALAIRES PAR LIVREUR (bonus)
-- =============================================================================
WITH recettes_journalieres AS (
    SELECT
        DATE(t.debut)       AS jour,
        t.livreur_id,
        t.moto_id,
        SUM(t.recette)      AS versement
    FROM tournees t
    GROUP BY DATE(t.debut), t.livreur_id, t.moto_id
),
parametre_applique AS (
    SELECT
        rj.jour,
        rj.livreur_id,
        rj.versement,
        (
            SELECT ps.id
            FROM parametres_salaire ps
            WHERE ps.date_application <= rj.jour
            ORDER BY ps.date_application DESC
            LIMIT 1
        )                   AS parametre_id
    FROM recettes_journalieres rj
)
SELECT
    l.nom,
    l.prenom,
    SUM(
        ROUND(
            pa.versement * IF(
                pa.versement >= ps.versement_minimum,
                ps.taux_superieur,
                ps.taux_inferieur
            ),
            2
        )
    )                       AS total_salaires
FROM parametre_applique pa
JOIN parametres_salaire ps ON ps.id = pa.parametre_id
JOIN livreurs l            ON l.id = pa.livreur_id
GROUP BY l.id, l.nom, l.prenom
ORDER BY total_salaires DESC;
