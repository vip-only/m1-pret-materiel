<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;

class AccueilController extends Controller
{
    public function accueil(): void
    {
        $counts = Equipement::decompte();
        $etats = ['Disponible', 'Prêté', 'En panne'];
        $totalGeneral = array_sum($counts);

        $this->vue('accueil', [
            'etats'        => $etats,
            'counts'       => $counts,
            'totalGeneral' => (int) $totalGeneral,
            'titre'        => 'Accueil',
        ]);
    }
}