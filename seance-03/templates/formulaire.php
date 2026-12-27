<h2>Nouveau prêt</h2>

<?php if ($erreurs !== []): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($erreurs as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= e(url('/prets/nouveau')) ?>" method="post">
    <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input
            type="text"
            id="emprunteur"
            name="emprunteur"
            class="form-control"
            value="<?= e($form['emprunteur']) ?>"
        >
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input
            type="email"
            id="email"
            name="email"
            class="form-control"
            value="<?= e($form['email']) ?>"
        >
    </div>

    <div class="mb-3">
        <label for="equipement_id" class="form-label">Équipement</label>
        <select id="equipement_id" name="equipement_id" class="form-select">
            <option value="">Équipements disponibles</option>
            <?php foreach ($equipements as $eq): ?>
                <option
                    value="<?= (int) $eq['id'] ?>"
                    <?= (string) (int) $eq['id'] === $form['equipement_id'] ? 'selected' : '' ?>
                >
                    <?= e($eq['reference'] . ' — ' . $eq['designation']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="row mb-3">
        <div class="col">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input
                type="date"
                id="date_sortie"
                name="date_sortie"
                class="form-control"
                value="<?= e($form['date_sortie']) ?>"
            >
        </div>
        <div class="col">
            <label for="date_retour_prevue" class="form-label">Retour prévu</label>
            <input
                type="date"
                id="date_retour_prevue"
                name="date_retour_prevue"
                class="form-control"
                value="<?= e($form['date_retour_prevue']) ?>"
            >
        </div>
    </div>

    <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea id="remarques" name="remarques" rows="3" class="form-control"><?= e($form['remarques']) ?></textarea>
    </div>

    <div class="d-grid">
        <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
    </div>
</form>