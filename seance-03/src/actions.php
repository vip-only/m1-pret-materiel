<?php

function action_accueil(): void
{
   $pdo = connecter();

    $stmt = $pdo->query('SELECT etat, COUNT(*) AS total FROM equipements GROUP BY etat');
    $rows = $stmt->fetchAll();

    $counts = array_column($rows, 'total', 'etat');
    $etats = ['Disponible', 'Prêté', 'En panne'];
    $totalGeneral = array_sum(array_column($rows, 'total'));

    vue('accueil', [
        'etats'        => $etats,
        'counts'       => $counts,
        'totalGeneral' => (int) $totalGeneral,
    ], 'Accueil');
}

function action_liste(): void
{
    $recherche = trim((string) ($_GET['q'] ?? ''));
    $pdo = connecter();

    if ($recherche === '') {
        $equipements = $pdo->query(
            'SELECT id, reference, designation, etat FROM equipements ORDER BY reference'
        )->fetchAll();
    } else {
        $stmt = $pdo->prepare(
            'SELECT id, reference, designation, etat
             FROM equipements
             WHERE designation LIKE :q OR reference LIKE :q
             ORDER BY reference'
        );
        $stmt->execute([':q' => '%' . $recherche . '%']);
        $equipements = $stmt->fetchAll();
    }

    vue('liste', [
        'recherche'   => $recherche,
        'equipements' => $equipements,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $stmtEquip = $pdo->prepare(
        'SELECT id, reference, designation, etat FROM equipements WHERE id = :id'
    );
    $stmtEquip->execute([':id' => $id]);
    $equipement = $stmtEquip->fetch();

    if ($equipement === false) {
        erreur(404, "L'identifiant demandé est invalide ou ne correspond à aucun équipement existant.");
    }

    $stmtPrets = $pdo->prepare(
        'SELECT id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques
         FROM prets
         WHERE equipement_id = :id
         ORDER BY date_sortie DESC, id DESC'
    );
    $stmtPrets->execute([':id' => $id]);
    $prets = $stmtPrets->fetchAll();

    vue('detail', [
        'equipement' => $equipement,
        'prets'      => $prets,
    ], (string) $equipement['reference']);
}

function action_formulaire(array $form = [], array $erreurs = []): void
{
    $pdo = connecter();

    $stmt = $pdo->query(
        "SELECT id, reference, designation
         FROM equipements
         WHERE etat = 'Disponible'
         ORDER BY reference"
    );
    $equipements = $stmt->fetchAll();

    $equipementPreselectionne = '';
    if (isset($_GET['equipement']) && filter_var($_GET['equipement'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) !== false) {
        $equipementPreselectionne = (string) $_GET['equipement'];
    }

    $defaults = [
        'emprunteur'         => '',
        'email'              => '',
        'equipement_id'      => $equipementPreselectionne,
        'date_sortie'        => '',
        'date_retour_prevue' => '',
        'remarques'          => '',
    ];

    $valeurs = array_merge($defaults, $form);

    vue('formulaire', [
        'equipements' => $equipements,
        'form'        => $valeurs,
        'erreurs'     => $erreurs,
    ], 'Formulaire de prêt de matériel');
}

function action_enregistrer(): void
{
    $form = [
        'emprunteur'         => trim((string) ($_POST['emprunteur'] ?? '')),
        'email'              => trim((string) ($_POST['email'] ?? '')),
        'equipement_id'      => trim((string) ($_POST['equipement_id'] ?? '')),
        'date_sortie'        => trim((string) ($_POST['date_sortie'] ?? '')),
        'date_retour_prevue' => trim((string) ($_POST['date_retour_prevue'] ?? '')),
        'remarques'          => trim((string) ($_POST['remarques'] ?? '')),
    ];

    $erreurs = [];

    if ($form['emprunteur'] === '') {
        $erreurs[] = 'Le champ emprunteur est obligatoire.';
    }
    if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($form['equipement_id'] === '' || !ctype_digit($form['equipement_id'])) {
        $erreurs[] = 'Le champ équipement est obligatoire.';
    }
    if ($form['date_sortie'] === '') {
        $erreurs[] = 'Le champ date de sortie est obligatoire.';
    }
    if ($form['date_retour_prevue'] === '' || $form['date_retour_prevue'] <= $form['date_sortie']) {
        $erreurs[] = 'Le retour prévu ne doit pas être antérieur ou égal à la sortie.';
    }

    if ($erreurs !== []) {
        http_response_code(422);
        action_formulaire($form, $erreurs);
        return;
    }

    $equipementId = (int) $form['equipement_id'];
    $pdo = null;

    try {
        $pdo = connecter();
        $pdo->beginTransaction();

        $check = $pdo->prepare('SELECT etat FROM equipements WHERE id = :id');
        $check->execute([':id' => $equipementId]);
        $etat = $check->fetchColumn();

        if ($etat === false) {
            throw new RuntimeException("L'équipement sélectionné n'existe pas.");
        }
        if ($etat !== 'Disponible') {
            throw new RuntimeException("Cet équipement n'est plus disponible.");
        }

        $insert = $pdo->prepare(
            'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
             VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
        );
        $insert->execute([
            ':equipement_id'      => $equipementId,
            ':emprunteur'         => $form['emprunteur'],
            ':email'              => $form['email'],
            ':date_sortie'        => $form['date_sortie'],
            ':date_retour_prevue' => $form['date_retour_prevue'],
            ':remarques'          => $form['remarques'] !== '' ? $form['remarques'] : null,
        ]);

        $update = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
        $update->execute([':id' => $equipementId]);

        $pdo->commit();
        flash_set('succes', 'Prêt enregistré');
        rediriger('/equipements/' . $equipementId);
    } catch (Throwable $ex) {
        if ($pdo instanceof PDO && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        http_response_code(422);
        action_formulaire($form, ['Enregistrement impossible : ' . $ex->getMessage()]);
    }
}

function action_retour(int $id): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }

    if ($pretId <= 0) {
        erreur(404, 'Prêt introuvable.');
    }

    $pdo = connecter();

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            'SELECT id, equipement_id, date_retour_effective
             FROM prets
             WHERE id = :id'
        );
        $stmt->execute([':id' => $pretId]);
        $pret = $stmt->fetch();

        if ($pret === false) {
            $pdo->rollBack();
            erreur(404, 'Prêt introuvable.');
        }

        $equipementId = (int) $pret['equipement_id'];

        // Ne met à jour la date effective que si le prêt est encore en cours
        if (empty($pret['date_retour_effective'])) {
            $updPret = $pdo->prepare(
                'UPDATE prets
                 SET date_retour_effective = :date_retour
                 WHERE id = :id AND date_retour_effective IS NULL'
            );
            $updPret->execute([
                ':date_retour' => date('Y-m-d'),
                ':id'          => $pretId,
            ]);
        }

        $updEq = $pdo->prepare(
            "UPDATE equipements
             SET etat = 'Disponible'
             WHERE id = :id"
        );
        $updEq->execute([':id' => $equipementId]);

        $pdo->commit();
        rediriger('/equipements/' . $equipementId);
    } catch (Throwable $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        erreur(500, 'Impossible d’enregistrer le retour.');
    }
}