<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine $app
 * @var \App\Utils\Config $config
 */

use App\Controller\HomeController;
use App\Controller\TourneeController;
use App\Middleware\SecurityHeadersMiddleware;
use flight\net\Router;

$router->group('', function (Router $router) {
    $router->get('/', [HomeController::class, 'index']);

    $router->get('/tournees', [TourneeController::class, 'index']);
    $router->post('/tournees', [TourneeController::class, 'store']);
}, [SecurityHeadersMiddleware::class]);
