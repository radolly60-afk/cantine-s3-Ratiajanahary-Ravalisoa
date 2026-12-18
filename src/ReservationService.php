<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * R3 et R4 : délai de préparation et disponibilité jour par jour.
 * Aucune lecture de l'horloge du serveur : toutes les dates viennent du formulaire.
 */
final class ReservationService
{
    /** Capacité maximale de la cuisine, en couverts par jour. */
    public const CAPACITE = 120;

    /**
     * R4 : couverts déjà réservés un jour donné.
     * Seules les réservations confirmées comptent ; les annulées libèrent leurs places.
     */
    public static function couvertsReservesLeJour(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * R3 : le premier jour doit tomber au moins 2 jours après la date du jour.
     * Retourne null si OK, sinon un message commençant par "R3".
     */
    public static function verifierR3(string $dateDebut, string $dateJour): ?string
    {
        $jour = new DateTime($dateJour);
        $debut = new DateTime($dateDebut);
        $ecart = (int) $jour->diff($debut)->format('%r%a');

        if ($ecart < 2) {
            return 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
        }

        return null;
    }

    /**
     * R4 : pour chaque jour de la période, déjà réservés + demandés <= 120.
     * Un seul jour en dépassement suffit à refuser toute la demande.
     * Retourne null si OK, sinon un message commençant par "R4".
     */
    public static function verifierR4(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $jour = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        while ($jour <= $fin) {
            $date = $jour->format('Y-m-d');
            $dejaReserves = self::couvertsReservesLeJour($pdo, $date);

            if ($dejaReserves + $couverts > self::CAPACITE) {
                return 'R4 : capacité dépassée le ' . $date . ' (' . $dejaReserves
                    . ' couverts déjà réservés + ' . $couverts . ' demandés).';
            }

            $jour->modify('+1 day');
        }

        return null;
    }
}
