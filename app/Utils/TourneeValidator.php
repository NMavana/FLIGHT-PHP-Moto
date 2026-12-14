<?php

declare(strict_types=1);

namespace App\Utils;

use flight\database\SimplePdo;

/**
 * Valide les données d'une tournée saisie dans le formulaire.
 */
final class TourneeValidator
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * @param array<string,mixed> $data
     * @return array<int,string> Messages d'erreur (tableau vide = données valides)
     */
    public function validate(array $data): array
    {
        $errors = [];

        $debut = trim((string) ($data['debut'] ?? ''));
        $fin = trim((string) ($data['fin'] ?? ''));
        $recette = $data['recette'] ?? '';
        $carburant = $data['carburant'] ?? '';
        $motoId = (int) ($data['moto_id'] ?? 0);
        $livreurId = (int) ($data['livreur_id'] ?? 0);
        $depotId = (int) ($data['depot_id'] ?? 0);
        $zoneId = (int) ($data['zone_id'] ?? 0);

        if ($debut === '') {
            $errors[] = 'La date et l\'heure de début sont obligatoires.';
        }
        if ($fin === '') {
            $errors[] = 'La date et l\'heure de fin sont obligatoires.';
        }
        if (!is_numeric($recette) || (float) $recette < 0) {
            $errors[] = 'La recette doit être un montant positif ou nul.';
        }
        if (!is_numeric($carburant) || (float) $carburant < 0) {
            $errors[] = 'Le carburant doit être un montant positif ou nul.';
        }
        if ($motoId <= 0) {
            $errors[] = 'La moto est obligatoire.';
        }
        if ($livreurId <= 0) {
            $errors[] = 'Le livreur est obligatoire.';
        }
        if ($depotId <= 0) {
            $errors[] = 'Le dépôt est obligatoire.';
        }
        if ($zoneId <= 0) {
            $errors[] = 'La zone est obligatoire.';
        }

        $debutTs = $debut === '' ? false : strtotime($debut);
        $finTs = $fin === '' ? false : strtotime($fin);

        if ($debut !== '' && $fin !== '' && ($debutTs === false || $finTs === false)) {
            $errors[] = 'Les dates saisies ne sont pas valides.';
        }

        if ($debutTs !== false && $finTs !== false) {
            if ($finTs <= $debutTs) {
                $errors[] = 'La fin de la tournée doit être postérieure à son début.';
            }

            if ($livreurId > 0 && $motoId > 0
                && $this->changeMotoEnCoursDeTournee($livreurId, $motoId, $debutTs, $finTs)) {
                $errors[] = 'Ce livreur utilise déjà une autre moto sur cette période : '
                    . 'il ne peut pas changer de moto en cours de tournée.';
            }
        }

        return $errors;
    }

    /**
     * Vrai si le livreur a déjà une tournée qui chevauche [debut, fin] avec une autre moto.
     */
    private function changeMotoEnCoursDeTournee(int $livreurId, int $motoId, int $debutTs, int $finTs): bool
    {
        $count = $this->db->fetchField(
            'SELECT COUNT(*) FROM tournees
             WHERE livreur_id = ?
               AND moto_id <> ?
               AND debut < ?
               AND fin > ?',
            [
                $livreurId,
                $motoId,
                date('Y-m-d H:i:s', $finTs),
                date('Y-m-d H:i:s', $debutTs),
            ]
        );

        return (int) $count > 0;
    }
}
