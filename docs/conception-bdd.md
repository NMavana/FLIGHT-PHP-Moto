# Conception de la base de données

TP Préparation Examen – Décembre 2026 · Coopérative de livraison à moto, Antananarivo

- **Binôme** : NJATOSOA Abrahama Mavana (4792) & ANDRYRAKOTO Diary Messi (ETU005068)
- **SGBD** : MySQL 8
- **Schéma graphique** : [`schema_bdd.pdf`](../schema_bdd.pdf) (MCD dessiné + MLD)
- **Scripts** : [`create_tables.sql`](../sql/create_tables.sql), [`insert_data.sql`](../sql/insert_data.sql), [`requetes.sql`](../sq/requetes.sql)

## Règles de gestion

| Code | Règle                                                                                                                                                              |
| ---- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| RG1  | Une moto peut effectuer plusieurs tournées ; une tournée est effectuée par une seule moto.                                                                         |
| RG2  | Un livreur peut effectuer plusieurs tournées ; une tournée est effectuée par un seul livreur.                                                                      |
| RG3  | Un livreur peut changer de moto d'un jour à l'autre, mais jamais en cours de tournée.                                                                              |
| RG4  | Une tournée part d'un dépôt vers une zone de livraison, puis revient au dépôt (aller-retour).                                                                      |
| RG5  | La distance en km d'une tournée est connue à l'avance : elle dépend du couple (dépôt de départ, zone de livraison).                                                |
| RG6  | La date et l'heure de fin d'une tournée sont postérieures à son début.                                                                                             |
| RG7  | La recette et le carburant sont des montants positifs ou nuls. Bénéfice = recette − carburant.                                                                     |
| RG8  | Une panne concerne une seule moto ; une moto peut avoir plusieurs pannes. Une panne a une date de début et une date de fin (`NULL` = panne en cours).              |
| RG9  | Une moto en panne ne devrait pas effectuer de tournée pendant la période de panne (règle métier contrôlée par l'application).                                      |
| RG10 | Le versement journalier d'un livreur est le total des recettes de sa moto pour la journée. Salaire = 25 % du versement s'il est ≥ au versement minimum, sinon 8 %. |
| RG11 | Les paramètres de salaire (minimum, pourcentages) sont historisés par date d'application : une modification ne change pas les salaires déjà calculés.              |
| RG12 | On suppose qu'une moto a un seul livreur par jour (nécessaire au calcul du salaire journalier).                                                                    |

## MCD (Modèle conceptuel de données)

### Entités

| Entité              | Attributs                                                                 |
| ------------------- | ------------------------------------------------------------------------- |
| `MOTO`              | id, immatriculation, marque, modèle                                       |
| `LIVREUR`           | id, nom, prénom, téléphone                                                |
| `DEPOT`             | id, nom, adresse                                                          |
| `ZONE`              | id, nom                                                                   |
| `TOURNEE`           | id, début, fin, recette, carburant                                        |
| `PANNE`             | id, début, fin, motif                                                     |
| `PARAMETRE_SALAIRE` | id, date d'application, versement minimum, taux supérieur, taux inférieur |

### Associations

| Association | Entités liées     | Cardinalités  | Attributs   |
| ----------- | ----------------- | ------------- | ----------- |
| `DISTANCE`  | DEPOT – ZONE      | (0,n) – (0,n) | distance_km |
| `REALISE`   | LIVREUR – TOURNEE | (0,n) – (1,1) |             |
| `UTILISE`   | MOTO – TOURNEE    | (0,n) – (1,1) |             |
| `PART_DE`   | DEPOT – TOURNEE   | (0,n) – (1,1) |             |
| `VA_VERS`   | ZONE – TOURNEE    | (0,n) – (1,1) |             |
| `SUBIT`     | MOTO – PANNE      | (0,n) – (1,1) |             |

Lecture : un livreur réalise 0 ou plusieurs tournées ; une tournée est réalisée par 1 et 1 seul livreur.

## MLD (Modèle logique de données)

`PK` = clé primaire, `FK` = clé étrangère, `UQ` = unicité.

```
motos (id PK, immatriculation UQ, marque, modele)

livreurs (id PK, nom, prenom, telephone)

depots (id PK, nom UQ, adresse)

zones (id PK, nom UQ)

distances (depot_id PK/FK -> depots, zone_id PK/FK -> zones, distance_km)

tournees (id PK, debut, fin, recette, carburant,
          moto_id FK -> motos, livreur_id FK -> livreurs,
          depot_id, zone_id, FK (depot_id, zone_id) -> distances)

pannes (id PK, moto_id FK -> motos, debut, fin NULL, motif)

parametres_salaire (id PK, date_application UQ, versement_minimum,
                    taux_superieur, taux_inferieur)
```

```mermaid
erDiagram
    MOTOS ||--o{ TOURNEES : utilise
    LIVREURS ||--o{ TOURNEES : realise
    DEPOTS ||--o{ TOURNEES : part_de
    ZONES ||--o{ TOURNEES : va_vers
    DEPOTS ||--o{ DISTANCES : origine
    ZONES ||--o{ DISTANCES : destination
    MOTOS ||--o{ PANNES : subit
```

### Correspondance MCD → MLD

- Chaque **entité** devient une table ; son identifiant devient la clé primaire.
- Une **association (1,n) – (1,1)** devient une clé étrangère dans la table du côté (1,1).
- L'**association n,n DISTANCE**, porteuse de `distance_km`, devient une table de jointure de clé primaire `(depot_id, zone_id)`.
- Les règles non exprimables en SQL (RG3, RG9, RG12) sont contrôlées par l'application.
