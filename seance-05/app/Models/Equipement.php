<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }
    public static function tous(string $recherche = ''): array
    {
        $recherche = trim($recherche);

        if ($recherche === '') {
            $stmt = Database::connexion()->query(
                'SELECT * FROM equipements ORDER BY reference'
            );
            return $stmt->fetchAll();
        }

        $stmt = Database::connexion()->prepare(
            'SELECT * FROM equipements
            WHERE designation LIKE :q
            ORDER BY reference'
        );
        $stmt->execute([':q' => "%{$recherche}%"]);

        return $stmt->fetchAll();
    }
    PUBLIC static function compterParEtat(): array
    {
        $stmt = Database::connexion()->query(
            'SELECT etat, COUNT(*) AS total FROM equipements GROUP BY etat'
        );
        return $stmt->fetchAll();
    }
    public static function disponibles(): array
    {
        $stmt = Database::connexion()->query(
            'SELECT * FROM equipements WHERE etat = "Disponible"'
        );
        return $stmt->fetchAll();
    }
    public static function estDisponible(int $id): bool
    {
        $stmt = Database::connexion()->prepare(
            'SELECT etat FROM equipements WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $etat = $stmt->fetchColumn();
        return $etat === 'Disponible';
    }
    public static function decompte(): array
    {
        $stmt = Database::connexion()->query(
            'SELECT etat, COUNT(*) AS total FROM equipements GROUP BY etat'
        );

        /** @var array<string, int> $result */
        $result = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        return $result;
    }
}
