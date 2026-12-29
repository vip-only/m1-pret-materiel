<h1 class="h4 mb-3">Tableau de bord</h1>

<table class="table table-striped table-hover mb-4">
    <thead>
        <tr>
            <th>État</th>
            <th class="text-end">Nombre</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($etats as $etat): ?>
            <?php $nb = (int) ($counts[$etat] ?? 0); ?>
            <tr>
                <td><?= e($etat) ?></td>
                <td class="text-end fw-bold"><?= $nb ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr>
            <th>Total équipements</th>
            <th class="text-end"><?= (int) $totalGeneral ?></th>
        </tr>
    </tfoot>
</table>