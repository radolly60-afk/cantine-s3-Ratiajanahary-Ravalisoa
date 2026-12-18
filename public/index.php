<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\Prix;
use App\ReservationService;
use App\Validation;

Flight::set('flight.views.path', __DIR__ . '/../views');

function afficherPage(PDO $pdo, ?string $message, string $type, array $saisie, string $dateJour): void
{
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => $saisie,
        'dateJour'     => $dateJour,
    ]);
}

Flight::route('GET /', function () {
    afficherPage(Database::connexion(), null, 'succes', [], '2026-03-02');
});

Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();

    $client    = trim($donnees['client'] ?? '');
    $menu      = $donnees['menu'] ?? '';
    $couverts  = $donnees['couverts'] ?? '';
    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin   = $donnees['date_fin'] ?? '';
    $dateJour  = $donnees['date_jour'] ?? '';

    $pdo = Database::connexion();

    $erreur = Validation::verifierR1($pdo, $client, $couverts, $menu)
        ?? Validation::verifierR2($dateDebut, $dateFin)
        ?? ReservationService::verifierR3($dateDebut, $dateJour)
        ?? ReservationService::verifierR4($pdo, $dateDebut, $dateFin, (int) $couverts);

    if ($erreur !== null) {
        afficherPage($pdo, $erreur, 'erreur', $donnees, $dateJour);
        return;
    }

    $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    $prixMenu = (int) $stmt->fetchColumn();
    $montant = Prix::calculer($prixMenu, (int) $couverts, $dateDebut, $dateFin, $dateJour);

    $stmt = $pdo->prepare(
        "INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :debut, :fin, :montant, 'confirmee', :date_reservation)"
    );
    $stmt->execute([
        ':client'           => $client,
        ':menu'             => $menu,
        ':couverts'         => (int) $couverts,
        ':debut'            => $dateDebut,
        ':fin'              => $dateFin,
        ':montant'          => $montant,
        ':date_reservation' => $dateJour,
    ]);
    $id = $pdo->lastInsertId();

    afficherPage($pdo, "Réservation n° $id enregistrée : montant $montant Ar.", 'succes', [], $dateJour);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $dateJour = Flight::request()->data->getData()['date_jour'] ?? '';

    $pdo = Database::connexion();
    [$message, $type] = Annulation::annuler($pdo, $id, $dateJour);

    afficherPage($pdo, $message, $type, [], $dateJour);
});

Flight::start();
