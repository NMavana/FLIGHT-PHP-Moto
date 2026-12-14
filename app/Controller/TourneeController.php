<?php

declare(strict_types=1);

namespace App\Controller;

use App\Utils\TourneeValidator;
use flight\database\SimplePdo;
use flight\Engine;

/**
 * Saisie d'une tournée.
 */
class TourneeController
{
    /** @var Engine */
    private $app;

    /** @var SimplePdo */
    private $db;

    /** @var TourneeValidator */
    private $validator;

    public function __construct(Engine $app, SimplePdo $db, TourneeValidator $validator)
    {
        $this->app = $app;
        $this->db = $db;
        $this->validator = $validator;
    }

    public function index(): void
    {
        $this->renderForm([], []);
    }

    public function store(): void
    {
        $data = $this->requestData();
        $errors = $this->validator->validate($data);

        $this->renderForm($data, $errors);
    }

    /**
     * @param array<string,mixed> $old
     * @param array<int,string>    $errors
     */
    private function renderForm(array $old, array $errors): void
    {
        $this->app->render('tournees/form', [
            'options' => $this->options(),
            'old' => $old,
            'errors' => $errors,
        ]);
    }

    /**
     * @return array<string,mixed>
     */
    private function requestData(): array
    {
        $data = $this->app->request()->data->getData();

        return [
            'debut' => trim((string) ($data['debut'] ?? '')),
            'fin' => trim((string) ($data['fin'] ?? '')),
            'recette' => trim((string) ($data['recette'] ?? '')),
            'carburant' => trim((string) ($data['carburant'] ?? '')),
            'moto_id' => (string) ($data['moto_id'] ?? ''),
            'livreur_id' => (string) ($data['livreur_id'] ?? ''),
            'depot_id' => (string) ($data['depot_id'] ?? ''),
            'zone_id' => (string) ($data['zone_id'] ?? ''),
        ];
    }

    /**
     * Données des listes déroulantes du formulaire.
     *
     * @return array<string,mixed>
     */
    private function options(): array
    {
        return [
            'motos' => $this->db->fetchAll('SELECT id, immatriculation FROM motos ORDER BY immatriculation'),
            'livreurs' => $this->db->fetchAll('SELECT id, nom, prenom FROM livreurs ORDER BY nom, prenom'),
            'depots' => $this->db->fetchAll('SELECT id, nom FROM depots ORDER BY nom'),
            'zones' => $this->db->fetchAll('SELECT id, nom FROM zones ORDER BY nom'),
        ];
    }
}
