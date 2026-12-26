<?php

require __DIR__ . '/inc/db.php';

$form['equipement_id'] = (int) ($_GET['equipement'] ?? 0);

$pdo = connecter();

$equipementBase = $pdo->query(
    "SELECT id, reference, designation
     FROM equipements
     WHERE etat= 'Disponible'"
);
$equipements = $equipementBase->fetchAll();

$form = [
    'emprunteur'         => '',
    'email'              => '',
    'equipement_id'      => isset($_GET['equipement']) ? (string) (int) $_GET['equipement'] : '',
    'date_sortie'        => '',
    'date_retour_prevue' => '',
    'remarques'          => '',
];
 $erreurs = [];

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $form = [
        'emprunteur'         => (string) ($_POST['emprunteur'] ?? ''),
        'email'              => (string) ($_POST['email'] ?? ''),
        'equipement_id'      => (string) ($_POST['equipement_id'] ?? ''),
        'date_sortie'        => (string) ($_POST['date_sortie'] ?? ''),
        'date_retour_prevue' => (string) ($_POST['date_retour_prevue'] ?? ''),
        'remarques'          => (string) ($_POST['remarques'] ?? ''),
    ];

    if($form['emprunteur']==''){
        $erreurs[] = 'Le champ emprunteur est obligatoire';
    }
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if($form['equipement_id']==''){
        $erreurs[] = 'Le champ equipement est obligatoire';
    }
    if($form['date_sortie']==''){
        $erreurs[] = 'Le champ date sortie est obligatoire';
    }
    if($form['date_retour_prevue'] <= $form['date_sortie']){
        $erreurs[] = 'Le retour prévu non antérieur à la sortie';
    }
    
    if ($erreurs === []) {
        try {
            $pdo->beginTransaction();
            
            $check = $pdo->prepare('SELECT etat FROM equipements WHERE id = :id');
            $check->execute([':id' => $equipementId]);
            $etat = $check->fetchColumn();
            if ($etat !== 'Disponible') {
                throw new RuntimeException("Cet équipement n'est plus disponible.");
            }
            
            $insert = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques) 
                VALUES ( :equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques )'
            );
            $insert->execute([
                ':equipement_id'      => $form['equipement_id'],
                ':emprunteur'         => $form['emprunteur'],
                ':email'              => $form['email'],
                ':date_sortie'        => $form['date_sortie'],
                ':date_retour_prevue' => $form['date_retour_prevue'],
                ':remarques'          => $form['remarques'] !== '' ? $form['remarques'] : null,
            ]);

            $update = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
            $update->execute([':id' => $form['equipement_id']]);

            $pdo->commit();
            header("Location: detail.php?id={$form['equipement_id']}");
            exit;
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "Enregistrement impossible : " . $ex->getMessage();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <title>Formulaire de Prêt de matériel</title>
</head>
<body>
    <?php include __DIR__ . '/inc/header.php'; ?>
    <main class="container py-4" style="max-width: 720px;">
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

        <form action="" method="post">
            <div class="mb-3">
                <label for="emprunteur" class="form-label">Nom de l emprunteur</label>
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
                <select id="equipement_id" name="equipement_id" class="form-se>
                        <option
                            value=""
                        >
                            Equipements disponibles
                        </option>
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
    </main>
    <?php include __DIR__ . '/inc/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>