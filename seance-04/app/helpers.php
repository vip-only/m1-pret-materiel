<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}
function e(?string $valeur): string
{
    return htmlspecialchars($valeur ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function url(string $chemin): string
{
    $chemin = '/' . ltrim($chemin, '/');
    $base = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    $base = rtrim($base, '/');
    $base = preg_replace('#/public$#', '', $base) ?: '';

    if ($base === '.') {
        $base = '';
    }

    return $base . $chemin;
}
function classe_etat(string $etat): string
{
    return match ($etat) {
        'disponible' => 'badge-ok',
        'prete', 'emprunte' => 'badge-warn',
        'hors_service', 'maintenance' => 'badge-ko',
        default => 'badge-neutre',
    };
}
function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    $fichier = RACINE . '/templates/' . ltrim($gabarit, '/') . '.php';
    if (!is_file($fichier)) {
        erreur(500, 'Gabarit introuvable.');
        return;
    }

    extract($donnees, EXTR_SKIP);

    ob_start();
    require $fichier;
    $contenu = ob_get_clean();

    $titre_page = $titre !== '' ? $titre : NOM_APPLICATION;

    require RACINE . '/templates/layout.php';
}
function rediriger(string $chemin): never
{
    $chemin = '/' . ltrim($chemin, '/');
    header('Location: ' . $chemin, true, 303);
    exit;
}
function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', [
        'code' => $code,
        'message' => $message,
    ], "Erreur $code");
    exit;
}

function flash_set(string $cle, string $message): void
{
    $_SESSION['_flash'][$cle] = $message;
}

function flash_get(string $cle): ?string
{
    if (!isset($_SESSION['_flash'][$cle])) {
        return null;
    }

    $message = (string) $_SESSION['_flash'][$cle];
    unset($_SESSION['_flash'][$cle]);

    if ($_SESSION['_flash'] === []) {
        unset($_SESSION['_flash']);
    }

    return $message;
}