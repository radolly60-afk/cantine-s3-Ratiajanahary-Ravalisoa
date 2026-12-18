<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

// R8 : annulation avec remboursement.
final class Annulation
{
    // Pourcentage remboursé selon l'écart (en jours) avant le premier jour.
    // null = annulation refusée (la réservation a déjà commencé).
    public static function pourcentage(int $ecart): ?int
    {
        if ($ecart < 0) {
            return null;
        }
        if ($ecart >= 7) {
            return 100;
        }
        if ($ecart >= 3) {
            return 50;
        }

        return 0;
    }

    // Annule la réservation. Renvoie [message, type] pour la page.
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        if (!Validation::dateValide($dateJour)) {
            return ['R8 : la date du jour doit être au format AAAA-MM-JJ.', 'erreur'];
        }

        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch();

        if ($reservation === false) {
            return ["R8 : la réservation n° $id n'existe pas.", 'erreur'];
        }
        if ($reservation['statut'] === 'annulee') {
            return ["R8 : la réservation n° $id est déjà annulée.", 'erreur'];
        }

        $ecart = (int) (new DateTime($dateJour))->diff(new DateTime($reservation['date_debut']))->format('%r%a');
        $pourcentage = self::pourcentage($ecart);

        if ($pourcentage === null) {
            return ["R8 : la réservation n° $id a déjà commencé, annulation impossible.", 'erreur'];
        }

        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        // On change le statut, on ne supprime jamais la ligne
        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :date, remboursement = :remboursement
             WHERE id = :id"
        );
        $stmt->execute([':date' => $dateJour, ':remboursement' => $remboursement, ':id' => $id]);

        return ["Réservation n° $id annulée : remboursement de $remboursement Ar ($pourcentage %).", 'succes'];
    }
}
