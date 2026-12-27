<form method="get" action="<?= e(url('/equipements')) ?>" class="row g-2 mb-3">
    <div class="col">
        <input
            type="search"
            name="q"
            class="form-control"
            value="<?= e($recherche) ?>"
            placeholder="Rechercher un équipement..."
        >
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Rechercher</button>
    </div>
</form>

<?php if (empty($equipements)): ?>
    <p>Aucun équipement</p>
<?php else: ?>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($equipements as $eq): ?>
            <tr>
                <td><?= e($eq['reference']) ?></td>
                <td><?= e($eq['designation']) ?></td>
                <td><span class="badge <?= e(classe_etat((string) $eq['etat'])) ?>"><?= e($eq['etat']) ?></span></td>
                <td>
                    <a class="btn btn-outline-primary btn-sm" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">
                        Voir
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>