<?php

namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $request): void
    {
        $methode = $request->methode();
        $chemin = $request->chemin();
        $cheminConnu = false;

        foreach ($this->routes as [$methodeRoute, $motif, [$classe, $methodeAction]]) {
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }
            $cheminConnu = true;

            if ($methodeRoute !== $methode) {
                continue;
            }

            array_shift($trouve);
            $controleur = new $classe($request);
            $controleur->$methodeAction(...array_map('intval', $trouve));
            return;
        }

        if ($cheminConnu) {
            erreur(405, 'Méthode non autorisée pour cette adresse.');
        }
        erreur(404, 'Page introuvable.');
    }
}

