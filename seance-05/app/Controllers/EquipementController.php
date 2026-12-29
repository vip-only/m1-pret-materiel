<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;

use Flight; 

class EquipementController 
{
    public function liste(): void
    {
        $recherche = trim((string) (Flight::request()->query->q ?? ''));

        $equipements = Equipement::tous($recherche);

        afficher('liste', [
            'recherche'   => $recherche,
            'equipements' => $equipements,
            'titre'       => 'Équipements'
        ]);
    }

    public function detail(string $id): void 
    {
        $equipement = Equipement::trouver((int) $id);

        if ($equipement === null) {
            erreur(404, "L'identifiant demandé est invalide ou ne correspond à aucun équipement existant.");
            return;
        }

        $prets = Pret::deEquipements((int) $id);

        afficher('detail', [
            'equipement' => $equipement,
            'prets'      => $prets
        ]);
    }
}