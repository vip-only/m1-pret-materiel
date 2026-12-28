<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $recherche = trim((string) ($_GET['q'] ?? ''));
        $equipements = Equipement::tous($recherche);

        $this->vue('liste', [
            'recherche'   => $recherche,
            'equipements' => $equipements,
            'titre'       => 'Équipements',
        ]);
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if ($equipement === null) {
            $this->erreur(404, "L'identifiant demandé est invalide ou ne correspond à aucun équipement existant.");
        }
        $prets = Pret::deEquipements($id);
        
        $this->vue('detail', [
            'equipement' => $equipement,
            'prets'      => $prets,
            'titre'      => 'Détail de l\'équipement',
        ]);
    }
}