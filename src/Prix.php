<?php

declare(strict_types=1);

namespace App;

use DateTime;

/**
 * R5, R6, R7 : calcul du montant d'une réservation.
 * Tout est en nombres entiers (Ariary) : aucune virgule, aucun round().
 */
final class Prix
{
    /**
     * R7 : arrondit à la centaine d'Ariary supérieure.
     * Un montant déjà multiple de 100 ne change pas.
     */
    public static function arrondirCentaineSuperieure(int $montant): int
    {
        $reste = $montant % 100;
        if ($reste === 0) {
            return $montant;
        }

        return $montant + (100 - $reste);
    }

    /**
     * Nombre de jours d'une période, premier et dernier jour compris.
     */
    public static function nombreJours(string $dateDebut, string $dateFin): int
    {
        $debut = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        return (int) $debut->diff($fin)->format('%r%a') + 1;
    }

    /**
     * Écart en jours entre la date du jour et le premier jour.
     * Peut être négatif si la réservation a déjà commencé.
     */
    public static function ecartJours(string $dateJour, string $dateDebut): int
    {
        $jour = new DateTime($dateJour);
        $debut = new DateTime($dateDebut);

        return (int) $jour->diff($debut)->format('%r%a');
    }

    /**
     * Calcule le montant : base -> majoration -> remise -> arrondi.
     *
     * @return array{montant:int, repas:int, base:int, majoration:int, remise:int, avantArrondi:int}
     */
    public static function calculer(
        int $prixMenu,
        int $couverts,
        string $dateDebut,
        string $dateFin,
        string $dateJour
    ): array {
        $nbJours = self::nombreJours($dateDebut, $dateFin);
        $repas = $couverts * $nbJours;

        // R5 : prix de base, puis majoration express de 10 % si l'écart est de 2 à 4 jours.
        $base = $repas * $prixMenu;
        $ecart = self::ecartJours($dateJour, $dateDebut);
        $majoration = ($ecart >= 2 && $ecart <= 4) ? intdiv($base * 10, 100) : 0;
        $apresMajoration = $base + $majoration;

        // R6 : remise de 10 % si le nombre de repas atteint 100, après la majoration.
        $remise = $repas >= 100 ? intdiv($apresMajoration * 10, 100) : 0;
        $apresRemise = $apresMajoration - $remise;

        // R7 : arrondi final à la centaine supérieure.
        $montant = self::arrondirCentaineSuperieure($apresRemise);

        return [
            'montant' => $montant,
            'repas' => $repas,
            'base' => $base,
            'majoration' => $majoration,
            'remise' => $remise,
            'avantArrondi' => $apresRemise,
        ];
    }
}
