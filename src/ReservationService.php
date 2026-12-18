<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class ReservationService
{
    public const CAPACITE = 120;

    public static function couvertsReservesLeJour(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0) FROM reservations
             WHERE statut = 'confirmee' AND date_debut <= :jour AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    public static function verifierR3(string $dateDebut, string $dateJour): ?string
    {
        if (Prix::ecartJours($dateJour, $dateDebut) < 2) {
            return 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
        }

        return null;
    }

    public static function verifierR4(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $jour = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        while ($jour <= $fin) {
            $date = $jour->format('Y-m-d');
            $deja = self::couvertsReservesLeJour($pdo, $date);

            if ($deja + $couverts > self::CAPACITE) {
                return "R4 : capacité dépassée le $date ($deja couverts déjà réservés + $couverts demandés).";
            }

            $jour->modify('+1 day');
        }

        return null;
    }
}
