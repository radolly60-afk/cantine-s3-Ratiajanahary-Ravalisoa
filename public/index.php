<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Annulation;
use App\Database;
use App\Prix;
use App\ReservationService;
use App\Validation;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});



Flight::route('POST /reserver', function () {
    // 1. Lire les champs du formulaire
    $donnees = Flight::request()->data->getData();

    $client    = trim($donnees['client'] ?? '');
    $menu      = $donnees['menu'] ?? '';
    $couverts  = $donnees['couverts'] ?? '';
    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin   = $donnees['date_fin'] ?? '';
    $dateJour  = $donnees['date_jour'] ?? '';

    $pdo = Database::connexion();

    // 2. Contrôles dans l'ordre R1, R2, R3, R4 : le premier refus s'affiche seul
    $erreur = Validation::verifierR1($pdo, $client, $couverts, $menu)
        ?? Validation::verifierR2($dateDebut, $dateFin)
        ?? ReservationService::verifierR3($dateDebut, $dateJour)
        ?? ReservationService::verifierR4($pdo, $dateDebut, $dateFin, (int) $couverts);

    if ($erreur !== null) {
        // Refus : rien n'est enregistré, on garde la saisie
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message'      => $erreur,
            'type'         => 'erreur',
            'saisie'       => $donnees,
            'dateJour'     => $dateJour,
        ]);
        return;
    }

    // 3. Calculer le montant (R5, R6, R7)
    $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $stmt->execute([':code' => $menu]);
    $prixMenu = (int) $stmt->fetchColumn();
    $montant = Prix::calculer($prixMenu, (int) $couverts, $dateDebut, $dateFin, $dateJour)['montant'];

    // 4. Enregistrer la réservation
    $stmt = $pdo->prepare(
        'INSERT INTO reservations (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES (:client, :menu, :couverts, :debut, :fin, :montant, :statut, :date_reservation)'
    );
    $stmt->execute([
        ':client'           => $client,
        ':menu'             => $menu,
        ':couverts'         => (int) $couverts,
        ':debut'            => $dateDebut,
        ':fin'              => $dateFin,
        ':montant'          => $montant,
        ':statut'           => 'confirmee',
        ':date_reservation' => $dateJour,
    ]);
    $id = $pdo->lastInsertId();


    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => "Réservation n° $id enregistrée : montant " . number_format($montant, 0, ',', ' ') . ' Ar.',
        'type'         => 'succes',
        'saisie'       => [],
        'dateJour'     => $dateJour,
    ]);
});

// T6 : annulation (R8)
Flight::route('POST /annuler/@id', function (string $id) {
    $dateJour = Flight::request()->data->getData()['date_jour'] ?? '';

    $pdo = Database::connexion();
    [$message, $type] = Annulation::annuler($pdo, $id, $dateJour);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'        => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'      => $message,
        'type'         => $type,
        'saisie'       => [],
        'dateJour'     => $dateJour,
    ]);
});

Flight::start();
