<?php
namespace App\Models;
use DateTimeImmutable;
use App\Core\Database;

class Pret{
    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        $equipementId = filter_var($valeurs['equipement_id'] ?? null, FILTER_VALIDATE_INT);
        if ($equipementId === false || $equipementId <= 0) {
            $erreurs[] = 'Veuillez sélectionner un équipement valide.';
        } else {
            $equipement = Equipement::trouver($equipementId);
            if (!is_array($equipement)) {
                $erreurs[] = 'Équipement introuvable.';
            } elseif (($equipement['etat'] ?? '') !== 'Disponible') {
                $erreurs[] = 'Cet équipement n’est pas disponible.';
            }
        }

        $emprunteur = trim((string) ($valeurs['emprunteur'] ?? ''));
        if ($emprunteur === '') {
            $erreurs[] = 'Le nom de l’emprunteur est obligatoire.';
        } elseif (mb_strlen($emprunteur) > 120) {
            $erreurs[] = 'Le nom de l’emprunteur ne doit pas dépasser 120 caractères.';
        }

        $email = trim((string) ($valeurs['email'] ?? ''));
        if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $erreurs[] = 'L’adresse e-mail est invalide.';
        }

        $dateEmpruntRaw = trim((string) ($valeurs['date_sortie'] ?? $valeurs['date_sortie'] ?? ''));
        $dateEmprunt = DateTimeImmutable::createFromFormat('Y-m-d', $dateEmpruntRaw);
        if ($dateEmprunt === false || $dateEmprunt->format('Y-m-d') !== $dateEmpruntRaw) {
            $erreurs[] = 'La date d’emprunt est invalide (format attendu : AAAA-MM-JJ).';
        }

        $dateRetourRaw = trim((string) ($valeurs['date_retour_prevue'] ?? ''));
        if ($dateRetourRaw !== '') {
            $dateRetour = DateTimeImmutable::createFromFormat('Y-m-d', $dateRetourRaw);
            if ($dateRetour === false || $dateRetour->format('Y-m-d') !== $dateRetourRaw) {
                $erreurs[] = 'La date de retour prévue est invalide (format attendu : AAAA-MM-JJ).';
            } elseif ($dateEmprunt !== false && $dateRetour < $dateEmprunt) {
               if ($dateRetour < $dateEmprunt) {
                    $erreurs[] = 'La date de retour prévue ne peut pas être antérieure à la date d’emprunt.';
                } else {
                    $dureeJours = (int) $dateEmprunt->diff($dateRetour)->format('%a');
                    if ($dureeJours > 14) {
                        $erreurs[] = sprintf(
                            'La durée du prêt ne peut pas dépasser %d jours.',
                            14
                        );
                    }
                }
            }
        }

        return $erreurs;
    }
    public static function enregistrer(array $valeurs): int
    {
        $pdo = Database::connexion();
        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO prets (
                    equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques
                ) VALUES (
                    :equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques
                )'
            );

            $dateEmprunt = trim((string) ($valeurs['date_sortie'] ?? $valeurs['date_sortie'] ?? ''));
            $retourPrevue = trim((string) ($valeurs['date_retour_prevue'] ?? ''));

            $stmt->execute([
                ':equipement_id'      => (int) $valeurs['equipement_id'],
                ':emprunteur'         => trim((string) $valeurs['emprunteur']),
                ':email'              => trim((string) $valeurs['email']),
                ':date_sortie'       => $dateEmprunt,
                ':date_retour_prevue' => $retourPrevue !== '' ? $retourPrevue : null,
                ':remarques'          => trim((string) ($valeurs['remarques'] ?? '')),
            ]);

            $id = (int) $pdo->lastInsertId();

            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id");
            $maj->execute([':id' => (int) $valeurs['equipement_id']]);

            $pdo->commit();
            return $id;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }
    public static function rendre($id):void{
        
        $pretId = (int) $id;
        

        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'SELECT id, equipement_id, date_retour_effective
                FROM prets
                WHERE id = :id'
            );
            $stmt->execute([':id' => $pretId]);
            $pret = $stmt->fetch();

            if ($pret === false) {
                $pdo->rollBack();
            }

            $equipementId = (int) $pret['equipement_id'];
            if (empty($pret['date_retour_effective'])) {
                $updPret = $pdo->prepare(
                    'UPDATE prets
                    SET date_retour_effective = :date_retour
                    WHERE id = :id AND date_retour_effective IS NULL'
                );
                $updPret->execute([
                    ':date_retour' => date('Y-m-d'),
                    ':id'          => $pretId,
                ]);
            }

            $updEq = $pdo->prepare(
                "UPDATE equipements
                SET etat = 'Disponible'
                WHERE id = :id"
            );
            $updEq->execute([':id' => $equipementId]);

            $pdo->commit();
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
        }
    }

    public static function deEquipements(int $equipementId): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':id' => $equipementId]);
        return $stmt->fetchAll();
    }
    public static function enRetard(): array
    {
        $stmt = Database::connexion()->query(
            "SELECT * FROM prets p JOIN equipements e ON p.equipement_id = e.id
            WHERE p.date_retour_prevue IS NOT NULL
              AND p.date_retour_effective IS NULL
              AND p.date_retour_prevue < DATE('now')
            ORDER BY p.date_retour_prevue ASC"
        );
        return $stmt->fetchAll();
    }
}