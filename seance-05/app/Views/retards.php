<h1><?= e($titre ?? 'Prêts en retard', ENT_QUOTES, 'UTF-8') ?></h1>

<?php if ($prets === []): ?>
    <p>Aucun prêt en retard.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Équipement</th>
                <th>Emprunteur</th>
                <th>E-mail</th>
                <th>Date de sortie</th>
                <th>Retour prévu</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prets as $pret): ?>
                <tr>
                    <td>
                        <?= e((string) ($pret['reference'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        —
                        <?= e((string) ($pret['designation'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td><?= e((string) ($pret['emprunteur'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= e((string) ($pret['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= e((string) ($pret['date_emprunt'] ?? $pret['date_sortie'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= e((string) ($pret['date_retour_prevue'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>