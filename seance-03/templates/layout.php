<?php
$courant = chemin_courant();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?= e($titre_page ?? NOM_APPLICATION) ?> — <?= e(NOM_APPLICATION) ?></title>
</head>
<body class="d-flex flex-column min-vh-100">
    <header class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
            <nav class="navbar-nav flex-row gap-3">
                <a class="nav-link<?= $courant === '/' ? ' active" aria-current="page' : '' ?>" href="<?= e(url('/')) ?>">Accueil</a>
                <a class="nav-link<?= str_starts_with($courant, '/equipements') ? ' active" aria-current="page' : '' ?>" href="<?= e(url('/equipements')) ?>">Équipements</a>
                <a class="nav-link<?= $courant === '/prets/nouveau' ? ' active" aria-current="page' : '' ?>" href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
            </nav>
        </div>
    </header>

    <main class="container my-4 flex-grow-1">
        <?= $contenu ?? '' ?>
    </main>

    <footer class="bg-light border-top py-3 mt-auto">
        <div class="container text-muted small">
            <?= e(NOM_APPLICATION) ?>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>