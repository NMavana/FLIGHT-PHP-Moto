<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Tournee;
use App\Utils\Config;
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

    /** @var Config */
    private $config;

    /** @var TourneeValidator */
    private $validator;

    public function __construct(Engine $app, SimplePdo $db, Config $config, TourneeValidator $validator)
    {
        $this->app = $app;
        $this->db = $db;
        $this->config = $config;
        $this->validator = $validator;
    }

    public function index(): void
    {
        $query = $this->app->request()->query->getData();

        $this->renderForm([], [], isset($query['ok']));
    }

    public function store(): void
    {
        $data = $this->requestData();
        $errors = $this->validator->validate($data);

        if ($errors === []) {
            $tournee = new Tournee($this->db);
            $tournee->debut = $this->toSqlDate((string) $data['debut']);
            $tournee->fin = $this->toSqlDate((string) $data['fin']);
            $tournee->recette = (float) $data['recette'];
            $tournee->carburant = (float) $data['carburant'];
            $tournee->moto_id = (int) $data['moto_id'];
            $tournee->livreur_id = (int) $data['livreur_id'];
            $tournee->depot_id = (int) $data['depot_id'];
            $tournee->zone_id = (int) $data['zone_id'];
            $tournee->insert();

            $this->app->redirect($this->config->baseUrl() . 'tournees?ok=1');
            return;
        }

        $this->renderForm($data, $errors, false);
    }

    /**
     * @param array<string,mixed> $old
     * @param array<int,string>    $errors
     */
    private function renderForm(array $old, array $errors, bool $success): void
    {
        $this->app->render('tournees/form', [
            'options' => $this->options(),
            'old' => $old,
            'errors' => $errors,
            'success' => $success,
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

    private function toSqlDate(string $value): string
    {
        $timestamp = strtotime($value);

        return $timestamp === false ? $value : date('Y-m-d H:i:s', $timestamp);
    }
}
