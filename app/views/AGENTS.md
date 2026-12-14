# AGENTS — Views (PHP templates)

Read root [AGENTS.md](../../AGENTS.md) first. Security: [SECURITY.md](../../SECURITY.md).

## Purpose

HTML (and fragments) only. **Native PHP templates** under `app/views/`. No Twig.

## Nuances (easy to get wrong)

1. **Engine:** `$app->render('home/index', $data)` renders `app/views/home/index.php` (`flight.views.extension` is `.php` in bootstrap). The name may omit the extension.
2. **Layout:** `layout/header.php` + `layout/footer.php`, included by each page:

   ```php
   $title = 'Accueil';
   require __DIR__ . '/../layout/header.php';
   ?>
   ... page HTML ...
   <?php require __DIR__ . '/../layout/footer.php';
   ```

3. **Globals available:** `base_url`, `app_env`, `csp_nonce` (set on the View in `services.php`). Prefer these over hardcoding hosts.
4. **Escaping:** PHP views do **not** auto-escape. Always escape dynamic output:

   ```php
   <?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?>
   ```

   Never echo raw request data (XSS).
5. **No business logic:** no DB calls, no `$_ENV`, no Flight facades in templates. Pass data from the controller.
6. **Links:** `$base_url` always ends with `/` (`Config::baseUrl()`), so `$base_url . 'posts'` joins correctly under `/` or `/myapp`.
7. **CSP:** prefer external assets in `public/`. Inline `<script>` or `<style>` needs `nonce="<?= htmlspecialchars($csp_nonce, ENT_QUOTES, 'UTF-8') ?>"`.
8. **Partials:** `require` with `__DIR__`-relative paths; keep names clear (`home/_row.php`).
9. **Static analysis:** `app/views` is excluded from PHPStan (templates receive extracted variables). Keep templates simple.
10. **JSON APIs** do not use views — controllers return `$app->json(...)`.

## Do not

- Add Twig, Blade, or Latte as a second view system.
- Put secrets or env dumps in templates for "debugging" on shared environments.
- Echo unescaped user input.
