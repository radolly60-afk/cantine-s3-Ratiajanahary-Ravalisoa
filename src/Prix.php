<?php

declare(strict_types=1);

namespace App;

use DateTime;

final class Prix
{
    public static function ecartJours(string $date1, string $date2): int
    {
        return (int) (new DateTime($date1))->diff(new DateTime($date2))->format('%r%a');
    }

    public static function arrondir(int $montant): int
    {
        if ($montant % 100 === 0) {
            return $montant;
        }

        return $montant + 100 - $montant % 100;
    }

    public static function calculer(int $prixMenu, int $couverts, string $dateDebut, string $dateFin, string $dateJour): int
    {
        $nbJours = self::ecartJours($dateDebut, $dateFin) + 1;
        $repas = $couverts * $nbJours;
        $montant = $repas * $prixMenu;

        $ecart = self::ecartJours($dateJour, $dateDebut);
        if ($ecart >= 2 && $ecart <= 4) {
            $montant = $montant + intdiv($montant * 10, 100);
        }

        if ($repas >= 100) {
            $montant = $montant - intdiv($montant * 10, 100);
        }

        return self::arrondir($montant);
    }
}
