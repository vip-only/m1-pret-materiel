<div class="alert alert-danger" role="alert">
    <h1 class="h4 alert-heading">Erreur <?= e((string) $code) ?></h1>
    <p class="mb-3"><?= e($message) ?></p>
    <a class="btn btn-outline-secondary btn-sm" href="<?= e(url('/')) ?>">
        Retour à l'accueil
    </a>
</div>