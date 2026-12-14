<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Utils\TourneeValidator;
use PHPUnit\Framework\TestCase;

class TourneeValidatorTest extends TestCase
{
    public function testDebutObligatoire(): void
    {
        $validator = new TourneeValidator();
        $errors = $validator->validate($this->validData(['debut' => '']));

        $this->assertContains('La date et l\'heure de début sont obligatoires.', $errors);
    }

    public function testFinObligatoire(): void
    {
        $validator = new TourneeValidator();
        $errors = $validator->validate($this->validData(['fin' => '']));

        $this->assertContains('La date et l\'heure de fin sont obligatoires.', $errors);
    }

    public function testRecetteDoitEtreUnMontantPositif(): void
    {
        $validator = new TourneeValidator();

        $this->assertContains(
            'La recette doit être un montant positif ou nul.',
            $validator->validate($this->validData(['recette' => 'abc']))
        );
        $this->assertContains(
            'La recette doit être un montant positif ou nul.',
            $validator->validate($this->validData(['recette' => '-5']))
        );
        $this->assertSame([], $validator->validate($this->validData(['recette' => '0'])));
    }

    public function testCarburantDoitEtreUnMontantPositif(): void
    {
        $validator = new TourneeValidator();

        $this->assertContains(
            'Le carburant doit être un montant positif ou nul.',
            $validator->validate($this->validData(['carburant' => 'abc']))
        );
        $this->assertContains(
            'Le carburant doit être un montant positif ou nul.',
            $validator->validate($this->validData(['carburant' => '-1']))
        );
        $this->assertSame([], $validator->validate($this->validData(['carburant' => '0'])));
    }

    public function testDonneesValidesSansErreur(): void
    {
        $validator = new TourneeValidator();

        $this->assertSame([], $validator->validate($this->validData()));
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
