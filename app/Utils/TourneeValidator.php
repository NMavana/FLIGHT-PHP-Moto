<?php

declare(strict_types=1);

namespace App\Utils;

/**
 * Valide les données d'une tournée saisie dans le formulaire.
 */
final class TourneeValidator
{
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

        return $errors;
    }
}
