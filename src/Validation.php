<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

// R1 et R2 : chaque fonction renvoie null si tout va bien, sinon le message d'erreur.
final class Validation
{
    // R1 : nom, couverts, menu
    public static function verifierR1(PDO $pdo, string $client, string $couverts, string $menu): ?string
    {
        $longueur = mb_strlen($client);
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts doit être un entier de 1 à 50.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    // R2 : format, ordre et durée des dates
    public static function verifierR2(string $dateDebut, string $dateFin): ?string
    {
        if (!self::dateValide($dateDebut) || !self::dateValide($dateFin)) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }

        if ($dateFin < $dateDebut) {
            return 'R2 : la date de fin est avant la date de début.';
        }

        $duree = (int) (new DateTime($dateDebut))->diff(new DateTime($dateFin))->format('%a') + 1;
        if ($duree > 5) {
            return 'R2 : la réservation dure au plus 5 jours.';
        }

        return null;
    }

    // Vrai si le texte est une date AAAA-MM-JJ qui existe (2026-02-30 : faux)
    public static function dateValide(string $texte): bool
    {
        $d = DateTime::createFromFormat('!Y-m-d', $texte);

        return $d !== false && $d->format('Y-m-d') === $texte;
    }
}
