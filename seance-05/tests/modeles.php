<?php

use App\Core\Database;
use App\Models\Equipement;
use App\Models\Pret;

$racine = dirname(__DIR__);

$dbTemp = sys_get_temp_dir() . '/test_equipements_' . bin2hex(random_bytes(6)) . '.sqlite';
$_ENV['DB_FILE'] = $dbTemp;
putenv('DB_FILE=' . $dbTemp);

require_once $racine . '/config/config.php';

$echecs = 0;

register_shutdown_function(static function () use ($dbTemp): void {
    if (class_exists(Database::class)) {
        $ref = new ReflectionClass(Database::class);
        if ($ref->hasProperty('pdo')) {
            $prop = $ref->getProperty('pdo');
            $prop->setValue(null, null);
        }
    }

    foreach ([$dbTemp, $dbTemp . '-wal', $dbTemp . '-shm'] as $fichier) {
        if (is_file($fichier)) {
            @unlink($fichier);
        }
    }
});

$configPath = $racine . '/config/config.php';
if (is_file($configPath)) {
    require_once $configPath;
}

require __DIR__ . '/../vendor/autoload.php';

$schemaPath = $racine . '/schema.sql';
$sql = file_get_contents($schemaPath);
if ($sql === false) {
    fwrite(STDERR, "Impossible de lire schema.sql\n");
    exit(1);
}

$pdo = Database::connexion();
$pdo->exec($sql);

function verifier(bool $condition, string $message): void
{
    global $echecs;

    if ($condition) {
        echo "[OK]    {$message}\n";
    } else {
        $echecs++;
        fwrite(STDERR, "[ÉCHEC] {$message}\n");
    }
}


// 1 tous() sans recherche et avec recherche
$tous = Equipement::tous();
verifier(count($tous) >= 2, 'Equipement::tous() sans recherche renvoie des équipements');

$premier = $tous[0] ?? null;
$motCle = is_array($premier) && isset($premier['designation'])
    ? mb_substr((string) $premier['designation'], 0, 4)
    : '';
$recherche = $motCle !== '' ? Equipement::tous($motCle) : [];
verifier(count($recherche) >= 1, 'Equipement::tous($recherche) filtre les résultats');

// 2 trouver() identifiant existant et inexistant
$idExistant = is_array($premier) ? (int) $premier['id'] : 0;
$trouveOk = Equipement::trouver($idExistant);
verifier(is_array($trouveOk) && (int) $trouveOk['id'] === $idExistant, 'Equipement::trouver() sur un ID existant');

$trouveKo = Equipement::trouver(999999);
verifier($trouveKo === null || $trouveKo === false, 'Equipement::trouver() sur un ID inexistant');

// 3 disponibles()
$disponibles = Equipement::disponibles();
$tousDisponibles = true;
foreach ($disponibles as $eq) {
    if (($eq['etat'] ?? '') !== 'Disponible') {
        $tousDisponibles = false;
        break;
    }
}
verifier(count($disponibles) >= 1 && $tousDisponibles, 'Equipement::disponibles() ne renvoie que des équipements "Disponible"');

$equipementTest = $disponibles[0] ?? null;
$equipementId = is_array($equipementTest) ? (int) $equipementTest['id'] : 0;

// 4 valider() : cas valide
$valide = [
    'emprunteur'         => 'Naina Rakoto',
    'email'              => 'naina@exemple.mg',
    'equipement_id'      => 1,
    'date_sortie'        => date('Y-m-d'),
    'date_retour_prevue' => date('Y-m-d', strtotime('+7 days')),
    'remarques'          => 'Test unitaire',
];
verifier(Pret::valider($valide) === [], 'Pret::valider() accepte un cas valide');

// 5 valider() : e-mail invalide
$emailInvalide = $valide;
$emailInvalide['email'] = 'pas-un-email';
verifier(Pret::valider($emailInvalide) !== [], 'Pret::valider() rejette un e-mail invalide');

// 6 enregistrer() + changement d'état de l'équipement
$pretId = Pret::enregistrer($valide);
$apresEnregistrement = Equipement::trouver($equipementId);
verifier(
    is_array($apresEnregistrement) && ($apresEnregistrement['etat'] ?? '') !== 'Disponible',
    'Pret::enregistrer() change l’état de l’équipement'
);

// 7 valider() : équipement déjà prêté
$dejaPrete = Pret::valider($valide);
verifier($dejaPrete !== [], 'Pret::valider() rejette un équipement déjà prêté');

// 8 rendre() + retour à "Disponible"
$idPretEffectif = is_int($pretId) && $pretId > 0
    ? $pretId
    : (int) $pdo->query("SELECT id FROM prets WHERE equipement_id = {$equipementId} ORDER BY id DESC LIMIT 1")->fetchColumn();

Pret::rendre($idPretEffectif);
$apresRetour = Equipement::trouver($equipementId);
verifier(
    is_array($apresRetour) && ($apresRetour['etat'] ?? '') === 'Disponible',
    'Pret::rendre() remet l’équipement à "Disponible"'
);

// 5. Résumé et code de sortie
echo "\nÉchecs : {$echecs}\n";
exit($echecs === 0 ? 0 : 1);