<?php

declare(strict_types=1);

namespace App;

use PDO;

final class Annulation
{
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

        $ecart = Prix::ecartJours($dateJour, $reservation['date_debut']);

        if ($ecart < 0) {
            return ["R8 : la réservation n° $id a déjà commencé, annulation impossible.", 'erreur'];
        }

        if ($ecart >= 7) {
            $pourcentage = 100;
        } elseif ($ecart >= 3) {
            $pourcentage = 50;
        } else {
            $pourcentage = 0;
        }

        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        $stmt = $pdo->prepare(
            "UPDATE reservations SET statut = 'annulee', date_annulation = :date, remboursement = :remboursement
             WHERE id = :id"
        );
        $stmt->execute([':date' => $dateJour, ':remboursement' => $remboursement, ':id' => $id]);

        return ["Réservation n° $id annulée : remboursement de $remboursement Ar ($pourcentage %).", 'succes'];
    }
}
