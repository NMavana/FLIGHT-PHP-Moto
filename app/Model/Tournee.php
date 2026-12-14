<?php

declare(strict_types=1);

namespace App\Model;

use flight\ActiveRecord;

/**
 * Tournée effectuée par un livreur avec une moto.
 *
 * @property int    $id
 * @property string $debut
 * @property string $fin
 * @property float  $recette
 * @property float  $carburant
 * @property int    $moto_id
 * @property int    $livreur_id
 * @property int    $depot_id
 * @property int    $zone_id
 *
 * @link https://docs.flightphp.com/awesome-plugins/active-record
 */
class Tournee extends ActiveRecord
{
    /**
     * @param mixed $databaseConnection PDO / SimplePdo / mysqli connection
     */
    public function __construct($databaseConnection)
    {
        parent::__construct($databaseConnection, 'tournees');
    }
}
