<?php

namespace App\Controllers;

use App\Models\Equipement;

class AccueilController
{
    public function index(): void
    {
        $counts = Equipement::decompte();
        if (!is_array($counts)) {
            $counts = [];
        }

        $etats = ['Disponible', 'Prêté', 'En panne'];
        $totalGeneral = array_sum($counts);

        afficher('accueil', [
            'etats'        => $etats,
            'counts'       => $counts,
            'totalGeneral' => (int) $totalGeneral,
        ], 'Accueil');
    }
}