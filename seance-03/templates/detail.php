    <?php $messageFlash = flash_get('succes'); ?>
<?php if ($messageFlash !== null): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= e($messageFlash) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
<?php endif; ?>
    <section class="card mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                <div>
                    <h1 class="h4 mb-1"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                    <p class="text-body-secondary mb-0">Identifiant #<?= (int) $equipement['id'] ?></p>
                </div>
                <span class="badge <?= e(classe_etat((string) $equipement['etat'])) ?> fs-6"><?= e($equipement['etat']) ?></span>
            </div>

            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <div class="mt-3">
                    <a href="<?= e(url('/prets/nouveau?equipement=' . (int) $equipement['id'])) ?>" class="btn btn-success">
                        Emprunter
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section>
        <h2 class="h5 mb-3">Historique des prêts</h2>

        <?php if ($prets === []): ?>
            <div class="alert alert-secondary mb-0">Aucun prêt enregistré pour cet équipement.</div>
        <?php else: ?>
            <ul>
                <?php foreach ($prets as $pret): ?>
                    <li class="mb-2">
                        <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?>
                        → <?= e($pret['date_retour_prevue']) ?>
                        <?php if (!empty($pret['date_retour_effective'])): ?>
                            <span class="badge text-bg-secondary ms-1">
                                Rendu le <?= e($pret['date_retour_effective']) ?>
                            </span>
                        <?php else: ?>
                            <form
                                method="post"
                                action="<?= e(url('/prets/' . (int) $pret['id'] . '/retour')) ?>"
                                class="d-inline ms-2"
                            >
                                <button type="submit" class="btn btn-sm btn-outline-success">
                                    Enregistrer le retour
                                </button>
                            </form>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>