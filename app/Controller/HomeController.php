<?php

declare(strict_types=1);

namespace App\Controller;

use App\Utils\Config;
use flight\Engine;

/**
 * Page d'accueil.
 *
 * Contrôleur canonique du squelette : pas de façade Flight::, pas de $_ENV,
 * uniquement des dépendances injectées.
 */
class HomeController
{
    /** @var Engine */
    private $app;

    /** @var Config */
    private $config;

    /**
     * @param Engine $app
     */
    public function __construct(Engine $app, Config $config)
    {
        $this->app = $app;
        $this->config = $config;
    }

    public function index(): void
    {
        $this->app->render('home/index', [
            'env' => $this->config->env(),
            'debug' => $this->config->isDebug(),
        ]);
    }
}
