<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

final class Disponibilite
{
    public const COUVERTS_MAX_PAR_JOUR = 120;
    public const DELAI_MINIMUM_JOURS = 2;

    // R3 : le premier jour doit tomber au moins 2 jours après la date du jour.
    public static function verifierDelai(string $dateDebut, string $dateJour): ?string
    {
        $ecart = (int) (new DateTime($dateJour))->diff(new DateTime($dateDebut))->format('%r%a');

        if ($ecart < self::DELAI_MINIMUM_JOURS) {
            return 'R3 : la réservation doit commencer au moins '
                . self::DELAI_MINIMUM_JOURS . ' jours après la date du jour.';
        }

        return null;
    }

    // Couverts des réservations CONFIRMÉES dont la période contient ce jour.
    public static function couvertsReservesLe(PDO $pdo, string $jour): int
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

    // R4 : pour chaque jour de la période, déjà réservés + demandés <= 120.
    public static function verifierDisponibilite(
        PDO $pdo,
        int $couverts,
        string $dateDebut,
        string $dateFin
    ): ?string {
        $jour = new DateTime($dateDebut);
        $fin = new DateTime($dateFin);

        while ($jour <= $fin) {
            $texte = $jour->format('Y-m-d');
            $deja = self::couvertsReservesLe($pdo, $texte);

            if ($deja + $couverts > self::COUVERTS_MAX_PAR_JOUR) {
                return "R4 : plus assez de places le $texte ("
                    . $deja . ' couverts déjà réservés sur ' . self::COUVERTS_MAX_PAR_JOUR . ').';
            }
            $jour->modify('+1 day');
        }

        return null;
    }
}