<?php

/**
 * En-tête commun des pages.
 *
 * Variables fournies par flight\template\View :
 *
 * @var string $base_url
 * @var string $title
 */

$base_url = isset($base_url) ? (string) $base_url : '/';
$title = isset($title) ? (string) $title : 'Application';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= htmlspecialchars($base_url . 'css/app.css', ENT_QUOTES, 'UTF-8') ?>">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>">Livraison Moto</a>
        <nav>
            <a href="<?= htmlspecialchars($base_url, ENT_QUOTES, 'UTF-8') ?>">Accueil</a>
            <a href="<?= htmlspecialchars($base_url . 'tournees', ENT_QUOTES, 'UTF-8') ?>">Tournées</a>
        </nav>
    </header>
    <main class="container">
