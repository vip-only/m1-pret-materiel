<?php
require __DIR__ . '/inc/db.php';

$recherche = $_GET['q'] ?? '';

$pdo = connecter();
if ($recherche === '') {
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
} else {
    $stmt = $pdo->prepare(
        'SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference'
    );
    $stmt->execute([':q' => '%' . $recherche . '%']);
    $equipements = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Équipements | Prêt de matériel</title>
</head>
<body>
    <?php include __DIR__ . '/inc/header.php'; ?>

    <main class="container py-3">
        <form method="get" action="liste.php" class="row g-2 mb-3">
            <div>
                <input
                    type="search"
                    name="q"
                    class="form-control"
                    value="<?= e($recherche) ?>"
                >
            </div>
            <div>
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
                        <td><?= e($eq['etat']) ?></td>
                        <td><a class="btn btn-outline-primary btn-sm" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/inc/footer.php'; ?>
</body>
</html>