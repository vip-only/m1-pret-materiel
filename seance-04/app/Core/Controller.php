<?php
namespace App\Core;

class Controller{
    public function vue(string $nom, array $donnees = []): void
    {
        extract($donnees);
        require __DIR__ . '../../Views/' . $nom . '.php';
    }
    public function rediriger(string $chemin): void
    {
        header('Location: ' . $chemin);
        exit;
    }
    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        echo $message;
        exit;
    }
}