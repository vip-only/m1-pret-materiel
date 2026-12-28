<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Pret;
use App\Models\Equipement;

class PretController extends Controller
{
    public function formulaire(array $form = [], array $erreurs = []): void
    {
        $defaults = [
            'emprunteur'         => '',
            'email'              => '',
            'equipement_id'      => $equipementPreselectionne,
            'date_sortie'        => '',
            'date_retour_prevue' => '',
            'remarques'          => '',
        ];

        $valeurs = array_merge($defaults, $form);

        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'form'    => $valeurs,
            'erreurs' => $erreurs,
            'titre'   => 'Formulaire de prêt de matériel',
        ]);
    }
    public function enregistrer(): void
    {
        $form = [
            'emprunteur'         => trim((string) ($_POST['emprunteur'] ?? '')),
            'email'              => trim((string) ($_POST['email'] ?? '')),
            'equipement_id'      => trim((string) ($_POST['equipement_id'] ?? '')),
            'date_sortie'        => trim((string) ($_POST['date_sortie'] ?? '')),
            'date_retour_prevue' => trim((string) ($_POST['date_retour_prevue'] ?? '')),
            'remarques'          => trim((string) ($_POST['remarques'] ?? '')),
        ];

        $erreurs = Pret::valider($form);

        if (!empty($erreurs)) {
            $this->formulaire($form, $erreurs);
            return;
        }

        Pret::enregistrer($form);

        $this->redirection('/prets/liste');
    }
    public function retards(): void
    {
        $prets = Pret::enRetard();

        $this->vue('retards', [
            'prets' => $prets,
            'titre' => 'Prêts en retard',
        ]);
    }
}