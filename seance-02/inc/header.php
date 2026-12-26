<?php
function nav_active(string $page): string
{
    $current = $GLOBALS['active_nav'] ?? basename($_SERVER['PHP_SELF']);
    return $current === $page ? ' active' : '';
}
?>
<header class="mb-4">
            <nav class="navbar navbar-expand-lg border-bottom mb-3">
                <div class="container-fluid px-0">
                    <a class="navbar-brand" href="index.php">Prêt de matériel</a>

                    <button
                        type="button"
                        class="navbar-toggler"
                        data-bs-toggle="collapse"
                        data-bs-target="#menu"
                        aria-controls="menu"
                        aria-expanded="false"
                        aria-label="Basculer la navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="menu">
                        <ul class="navbar-nav ms-auto gap-2">
                            <li class="nav-item">
                                <a class="nav-link<?= nav_active('index.php') ?>" href="index.php">Accueil</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link<?= nav_active('liste.php') ?>" href="liste.php">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link<?= nav_active('formulaire.php') ?>" href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <a href="liste.php" class="text-decoration-none">← Retour à la liste</a>
        </header>