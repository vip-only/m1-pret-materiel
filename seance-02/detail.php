<?php
require __DIR__ . '/inc/db.php';

$rawId = $_GET['id'] ?? '';
$equipementId = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

$equipement = null;
$prets = [];
$erreur404 = false;

if ($equipementId === false) {
    $erreur404 = true;
} else {
    try {
        $pdo = connecter();

        $stmtEquip = $pdo->prepare(
            'SELECT id, reference, designation, etat
             FROM equipements
             WHERE id = :id'
        );
        $stmtEquip->execute([':id' => $equipementId]);
        $equipement = $stmtEquip->fetch();

        if ($equipement === false) {
            $erreur404 = true;
        } else {
            $stmtPrets = $pdo->prepare(
                'SELECT id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques
                 FROM prets
                 WHERE equipement_id = :id
                 ORDER BY date_sortie DESC, id DESC'
            );
            $stmtPrets->execute([':id' => $equipementId]);
            $prets = $stmtPrets->fetchAll();
        }
    } catch (Throwable $ex) {
        $erreur404 = true;
    }
}

if ($erreur404) {
    http_response_code(404);
}

$badgeClass = match ($equipement['etat'] ?? '') {
    'Disponible' => 'text-bg-success',
    'Prêté'      => 'text-bg-warning',
    'En panne'   => 'text-bg-danger',
    default      => 'text-bg-secondary',
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <title><?= $erreur404 ? 'Équipement introuvable' : e($equipement['reference']) ?> | Prêt de matériel</title>
</head>
<body>
    <div class="container py-3" style="max-width: 900px;">
        
    <?php include __DIR__ . '/inc/header.php'; ?>
        <main>
            <?php if ($erreur404): ?>
                <div class="alert alert-danger" role="alert">
                    <h1 class="h4 alert-heading">404 — Équipement introuvable</h1>
                    <p class="mb-0">L'identifiant demandé est invalide ou ne correspond à aucun équipement existant.</p>
                </div>
            <?php else: ?>
                <section class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                            <div>
                                <h1 class="h4 mb-1"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h1>
                                <p class="text-body-secondary mb-0">Identifiant #<?= (int) $equipement['id'] ?></p>
                            </div>
                            <span class="badge <?= e($badgeClass) ?> fs-6"><?= e($equipement['etat']) ?></span>
                        </div>

                        <?php if ($equipement['etat'] === 'Disponible'): ?>
                            <div class="mt-3">
                                <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-success">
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
                                <li>
                                    <?= e($pret['emprunteur']) ?> · <?= e($pret['date_sortie']) ?>
                                    → <?= e($pret['date_retour_prevue']) ?>
                                    <?php if (!empty($pret['date_retour_effective'])): ?>
                                        <?= e($pret['date_retour_effective']) ?>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </section>
            <?php endif; ?>
        </main>
                    
        <?php include __DIR__ . '/inc/footer.php'; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>