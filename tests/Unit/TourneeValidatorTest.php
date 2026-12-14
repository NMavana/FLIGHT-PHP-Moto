<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Utils\TourneeValidator;
use flight\database\SimplePdo;
use PHPUnit\Framework\TestCase;

class TourneeValidatorTest extends TestCase
{
    /** @var SimplePdo */
    private $db;

    protected function setUp(): void
    {
        $this->db = new SimplePdo('sqlite::memory:');
        $this->db->exec(
            'CREATE TABLE tournees (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                debut TEXT NOT NULL,
                fin TEXT NOT NULL,
                recette REAL NOT NULL,
                carburant REAL NOT NULL,
                moto_id INTEGER NOT NULL,
                livreur_id INTEGER NOT NULL,
                depot_id INTEGER NOT NULL,
                zone_id INTEGER NOT NULL
            )'
        );
    }

    private function validator(): TourneeValidator
    {
        return new TourneeValidator($this->db);
    }

    public function testDebutObligatoire(): void
    {
        $errors = $this->validator()->validate($this->validData(['debut' => '']));

        $this->assertContains('La date et l\'heure de début sont obligatoires.', $errors);
    }

    public function testFinObligatoire(): void
    {
        $errors = $this->validator()->validate($this->validData(['fin' => '']));

        $this->assertContains('La date et l\'heure de fin sont obligatoires.', $errors);
    }

    public function testRecetteDoitEtreUnMontantPositif(): void
    {
        $this->assertContains(
            'La recette doit être un montant positif ou nul.',
            $this->validator()->validate($this->validData(['recette' => 'abc']))
        );
        $this->assertContains(
            'La recette doit être un montant positif ou nul.',
            $this->validator()->validate($this->validData(['recette' => '-5']))
        );
        $this->assertSame([], $this->validator()->validate($this->validData(['recette' => '0'])));
    }

    public function testCarburantDoitEtreUnMontantPositif(): void
    {
        $this->assertContains(
            'Le carburant doit être un montant positif ou nul.',
            $this->validator()->validate($this->validData(['carburant' => 'abc']))
        );
        $this->assertContains(
            'Le carburant doit être un montant positif ou nul.',
            $this->validator()->validate($this->validData(['carburant' => '-1']))
        );
        $this->assertSame([], $this->validator()->validate($this->validData(['carburant' => '0'])));
    }

    public function testFinDoitEtrePosterieureAuDebut(): void
    {
        $errors = $this->validator()->validate($this->validData([
            'debut' => '2026-12-14T12:00',
            'fin' => '2026-12-14T08:00',
        ]));

        $this->assertContains('La fin de la tournée doit être postérieure à son début.', $errors);
    }

    public function testLivreurNeChangePasDeMotoEnCoursDeTournee(): void
    {
        $this->db->exec(
            "INSERT INTO tournees (debut, fin, recette, carburant, moto_id, livreur_id, depot_id, zone_id)
             VALUES ('2026-12-14 08:00:00', '2026-12-14 12:00:00', 50000, 10000, 1, 1, 1, 1)"
        );

        // Même livreur, autre moto, créneau qui chevauche -> erreur
        $errors = $this->validator()->validate($this->validData([
            'debut' => '2026-12-14T11:00',
            'fin' => '2026-12-14T13:00',
            'moto_id' => '2',
        ]));
        $this->assertContains(
            'Ce livreur utilise déjà une autre moto sur cette période : '
            . 'il ne peut pas changer de moto en cours de tournée.',
            $errors
        );

        // Même livreur, même moto -> autorisé
        $this->assertSame([], $this->validator()->validate($this->validData([
            'debut' => '2026-12-14T11:00',
            'fin' => '2026-12-14T13:00',
            'moto_id' => '1',
        ])));

        // Autre livreur -> autorisé
        $this->assertSame([], $this->validator()->validate($this->validData([
            'debut' => '2026-12-14T11:00',
            'fin' => '2026-12-14T13:00',
            'moto_id' => '2',
            'livreur_id' => '2',
        ])));

        // Créneau non chevauchant -> autorisé
        $this->assertSame([], $this->validator()->validate($this->validData([
            'debut' => '2026-12-14T13:00',
            'fin' => '2026-12-14T15:00',
            'moto_id' => '2',
        ])));
    }

    public function testDonneesValidesSansErreur(): void
    {
        $this->assertSame([], $this->validator()->validate($this->validData()));
    }

    /**
     * @param array<string,mixed> $override
     * @return array<string,mixed>
     */
    private function validData(array $override = []): array
    {
        return array_merge([
            'debut' => '2026-12-14T08:00',
            'fin' => '2026-12-14T12:00',
            'recette' => '50000',
            'carburant' => '10000',
            'moto_id' => '1',
            'livreur_id' => '1',
            'depot_id' => '1',
            'zone_id' => '1',
        ], $override);
    }
}
