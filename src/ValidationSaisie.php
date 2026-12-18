<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

class ValidationSaisie
{
    /**
     * R1 : nom, couverts, menu. Retourne un message d'erreur, ou null si tout est correct.
     */
    public static function verifierR1(string $client, string $couverts, string $menu, PDO $pdo): ?string
    {
        $longueur = mb_strlen(trim($client));
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        // Seulement 1 ou 2 chiffres : refuse "abc", "12,5", "-3" et évite un nombre géant.
        if (!preg_match('/^[0-9]{1,2}$/', trim($couverts))) {
            return 'R1 : le nombre de couverts doit être un entier de 1 à 50.';
        }
        $nombre = (int) trim($couverts);
        if ($nombre < 1 || $nombre > 50) {
            return 'R1 : le nombre de couverts doit être un entier de 1 à 50.';
        }

        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }

    /**
     * R2 : format et existence des dates, ordre, durée de 5 jours au plus.
     */
    public static function verifierR2(string $dateDebut, string $dateFin): ?string
    {
        $debut = self::lireDate(trim($dateDebut));
        $fin = self::lireDate(trim($dateFin));
        if ($debut === null || $fin === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister vraiment.';
        }

        if ($fin < $debut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        // premier et dernier jour compris : écart + 1
        $duree = (int) $debut->diff($fin)->format('%a') + 1;
        if ($duree > 5) {
            return 'R2 : la durée ne peut pas dépasser 5 jours.';
        }

        return null;
    }

    /**
     * Transforme un texte AAAA-MM-JJ en DateTime, ou null si la date n'est pas valide.
     */
    private static function lireDate(string $texte): ?DateTime
    {
        $date = DateTime::createFromFormat('!Y-m-d', $texte);
        // createFromFormat accepte 2026-02-30 (devenu le 2 mars) : on compare avec le texte saisi.
        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }
        return $date;
    }
}