<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\Disponibilite;
use App\ValidationSaisie;

Flight::set('flight.views.path', __DIR__ . '/../views');

/**
 * Réaffiche la page unique : liste des réservations, menus, message éventuel.
 */
function afficherAccueil(?string $message, string $type, array $saisie, string $dateJour): void
{
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    afficherAccueil(null, 'succes', [], '2026-03-02');
});

// T1 : enregistrement d'une réservation.
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();

    $client = trim($donnees['client'] ?? '');
    $menu = $donnees['menu'] ?? '';
    $couverts = $donnees['couverts'] ?? '';
    $dateDebut = $donnees['date_debut'] ?? '';
    $dateFin = $donnees['date_fin'] ?? '';
    $dateJour = $donnees['date_jour'] ?? '';

    $pdo = Database::connexion();

    // Contrôles dans l'ordre : R1, R2, R3, puis R4. Le premier refus s'affiche seul.
    $erreur = ValidationSaisie::verifierR1($client, (string) $couverts, $menu, $pdo)
        ?? ValidationSaisie::verifierR2($dateDebut, $dateFin)
        ?? Disponibilite::verifierDelai($dateDebut, $dateJour)
        ?? Disponibilite::verifierDisponibilite($pdo, (int) trim((string) $couverts), $dateDebut, $dateFin);

    if ($erreur !== null) {
        afficherAccueil($erreur, 'erreur', $donnees, $dateJour);
        return;
    }

    $stmt = $pdo->prepare(
        'INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, 0, \'confirmee\', :date_reservation)'
    );
    $stmt->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => $couverts,
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':date_reservation' => $dateJour,
    ]);
    $id = $pdo->lastInsertId();

    afficherAccueil("Réservation n° $id enregistrée.", 'succes', [], $dateJour);
});

Flight::start();