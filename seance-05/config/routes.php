<?php
use App\Controllers\AccueilController;
use App\Controllers\EquipementController;
use App\Controllers\PretController;

Flight::route('GET /', [AccueilController::class, 'index']);
Flight::route('GET /equipements', [EquipementController::class, 'liste']);
Flight::route('GET /equipements/@id:[0-9]+', [EquipementController::class, 'detail']);
// Flight::route('GET /prets/nouveau', [PretController::class, 'formulaire']);
// Flight::route('POST /prets/nouveau', [PretController::class, 'enregistrer']);
// Flight::route('POST /prets/@id:[0-9]+/retour', [PretController::class, 'retour']);
// Flight::route('GET /prets/retards', [PretController::class, 'retards']);

$journaliserPret = static function (): void {
    $req = Flight::request();
    $ligne = gmdate('c') . " {$req->method} {$req->url}\n";
    @file_put_contents(RACINE . '/data/acces.log', $ligne, FILE_APPEND | LOCK_EX);
};

Flight::group('/prets', static function (): void {
    Flight::route('GET /nouveau',            [PretController::class, 'formulaire']);
    Flight::route('POST /nouveau',           [PretController::class, 'enregistrer']);
    Flight::route('POST /@id:[0-9]+/retour', [PretController::class, 'retour']);
    Flight::route('GET /retards',            [PretController::class, 'retards']);
}, [$journaliserPret]);

Flight::map('notFound', function (): void {
    erreur(404, 'La page demandée est introuvable.');
});
