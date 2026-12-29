<?php

namespace App\Controllers;

use App\Models\Equipement;
use App\Models\Pret;
use Flight;

class PretController
{
    public function formulaire(array $form = [], array $erreurs = []): void
    {
        $equipementPreselectionne = (string) (Flight::request()->query->equipement_id ?? '');

        $defaults = [
            'emprunteur'         => '',
            'email'              => '',
            'equipement_id'      => $equipementPreselectionne,
            'date_sortie'        => '',
            'date_retour_prevue' => '',
            'remarques'          => '',
        ];

        $valeurs = array_merge($defaults, $form);

        
        afficher('formulaire', [
            'equipements' => Equipement::disponibles(),
            'form'        => $valeurs,
            'erreurs'     => $erreurs
        ]);
    }

    public function enregistrer(): void
    {
        $data = Flight::request()->data;

        $form = [
            'emprunteur'         => trim((string) ($data->emprunteur ?? '')),
            'email'              => trim((string) ($data->email ?? '')),
            'equipement_id'      => trim((string) ($data->equipement_id ?? '')),
            'date_sortie'        => trim((string) ($data->date_sortie ?? '')),
            'date_retour_prevue' => trim((string) ($data->date_retour_prevue ?? '')),
            'remarques'          => trim((string) ($data->remarques ?? '')),
        ];

        $erreurs = Pret::valider($form);

        if (!empty($erreurs)) {
            $this->formulaire($form, $erreurs);
            return;
        }

        Pret::enregistrer($form);

        // redirection('/prets/liste');
        // Flight::redirect('/prets/liste');
        Flight::redirect('/equipements/' . $form['equipement_id']);
    }
    public function retour(string $id): void
    {
        Pret::rendre((int) $id);

        Flight::redirect('/prets/retards');
    }
    public function retards(): void
    {
        $prets = Pret::enRetard();

        vue('retards', [
            'prets' => $prets,
        ], 'Prêts en retard');
        
        afficher('retards', [
            'prets' => $prets
        ]);
    }
}