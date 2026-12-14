<?php

/**
 * Page d'accueil.
 *
 * @var string $env
 * @var bool   $debug
 */

$title = 'Accueil';
require __DIR__ . '/../layout/header.php';
?>
<section class="card">
    <h1>Coopérative de livraison à moto</h1>
    <p>Squelette MVC FlightPHP prêt à être étendu.</p>
    <p class="muted">
        Environnement : <code><?= htmlspecialchars($env, ENT_QUOTES, 'UTF-8') ?></code>
        · Debug : <code><?= $debug ? 'activé' : 'désactivé' ?></code>
    </p>
</section>

<section class="card">
    <h2>Prochaines étapes</h2>
    <ol>
        <li>Ajouter une route dans <code>app/config/routes.php</code>.</li>
        <li>Créer un contrôleur dans <code>app/Controller/</code>.</li>
        <li>Créer un modèle dans <code>app/Model/</code> si besoin.</li>
        <li>Créer la vue PHP correspondante dans <code>app/views/</code>.</li>
    </ol>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
