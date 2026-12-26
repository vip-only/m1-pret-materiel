<?php
declare(strict_types=1);

require __DIR__ . '/inc/db.php';

if (!function_exists('e')) {
    function e(?string $texte): string
    {
        return htmlspecialchars($texte ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

$pdo = connecter();

$stmt = $pdo->query('SELECT etat, COUNT(*) AS total FROM equipements GROUP BY etat');
$rows = $stmt->fetchAll();

$counts = array_column($rows, 'total', 'etat');
$etats = ['Disponible', 'Prêté', 'En panne'];
$totalGeneral = array_sum(array_column($rows, 'total'));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title>Accueil | Prêt de matériel</title>
</head>
<body>
    <?php include __DIR__ . '/inc/header.php'; ?>

    <main class="container py-4">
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
    </main>

    <?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>