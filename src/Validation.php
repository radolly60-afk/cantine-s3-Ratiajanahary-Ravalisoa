<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Validation
{
    public static function verifierR1(PDO $pdo, string $client, string $couverts, string $menu): ?string
    {
        if (mb_strlen($client) < 1 || mb_strlen($client) > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            return 'R1 : le nombre de couverts doit être un entier de 1 à 50.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return "R1 : ce menu n'existe pas.";
        }

        return null;
    }

    public static function verifierR2(string $dateDebut, string $dateFin): ?string
    {
        if (!self::dateValide($dateDebut) || !self::dateValide($dateFin)) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }

        if ($dateFin < $dateDebut) {
            return 'R2 : la date de fin est avant la date de début.';
        }

        if (Prix::ecartJours($dateDebut, $dateFin) + 1 > 5) {
            return 'R2 : la réservation dure au plus 5 jours.';
        }

        return null;
    }

    public static function dateValide(string $texte): bool
    {
        $d = DateTime::createFromFormat('!Y-m-d', $texte);

        return $d !== false && $d->format('Y-m-d') === $texte;
    }
}
