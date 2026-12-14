<?php

/**
 * Formulaire de saisie d'une tournée.
 *
 * @var array<string,mixed> $options
 * @var array<string,mixed> $old
 * @var array<int,string>   $errors
 * @var bool                $success
 */

$title = 'Saisie d\'une tournée';
require __DIR__ . '/../layout/header.php';

$e = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>
<section class="card">
    <h1>Saisie d'une tournée</h1>

    <?php if ($success): ?>
        <p class="success">Tournée enregistrée.</p>
    <?php endif; ?>

    <?php if ($errors !== []): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= $e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="<?= $e($base_url . 'tournees') ?>" class="form">
        <div class="grid-2">
            <div class="field">
                <label for="debut">Date et heure de début</label>
                <input type="datetime-local" id="debut" name="debut" value="<?= $e($old['debut'] ?? '') ?>" required>
            </div>

            <div class="field">
                <label for="fin">Date et heure de fin</label>
                <input type="datetime-local" id="fin" name="fin" value="<?= $e($old['fin'] ?? '') ?>" required>
            </div>

            <div class="field">
                <label for="recette">Montant de la recette (frais encaissés)</label>
                <input type="number" id="recette" name="recette" step="0.01" min="0" value="<?= $e($old['recette'] ?? '') ?>" required>
            </div>

            <div class="field">
                <label for="carburant">Montant du carburant</label>
                <input type="number" id="carburant" name="carburant" step="0.01" min="0" value="<?= $e($old['carburant'] ?? '') ?>" required>
            </div>
        </div>

        <div class="grid-2">
            <div class="field">
                <label for="moto_id">Moto</label>
                <select id="moto_id" name="moto_id" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($options['motos'] as $moto): ?>
                        <option value="<?= $e($moto['id']) ?>" <?= (string) ($old['moto_id'] ?? '') === (string) $moto['id'] ? 'selected' : '' ?>>
                            <?= $e($moto['immatriculation']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="livreur_id">Livreur</label>
                <select id="livreur_id" name="livreur_id" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($options['livreurs'] as $livreur): ?>
                        <option value="<?= $e($livreur['id']) ?>" <?= (string) ($old['livreur_id'] ?? '') === (string) $livreur['id'] ? 'selected' : '' ?>>
                            <?= $e($livreur['prenom'] . ' ' . $livreur['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="depot_id">Dépôt de départ</label>
                <select id="depot_id" name="depot_id" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($options['depots'] as $depot): ?>
                        <option value="<?= $e($depot['id']) ?>" <?= (string) ($old['depot_id'] ?? '') === (string) $depot['id'] ? 'selected' : '' ?>>
                            <?= $e($depot['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="field">
                <label for="zone_id">Zone de livraison</label>
                <select id="zone_id" name="zone_id" required>
                    <option value="">-- Choisir --</option>
                    <?php foreach ($options['zones'] as $zone): ?>
                        <option value="<?= $e($zone['id']) ?>" <?= (string) ($old['zone_id'] ?? '') === (string) $zone['id'] ? 'selected' : '' ?>>
                            <?= $e($zone['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="actions">
            <button type="submit">Enregistrer la tournée</button>
        </div>
    </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
