<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

final class Disponibilite 
{
    public const CAPACITE_JOUR = 120;
    public const DELAI_MIN_JOURS = 2;

    /**
     * Écart en jours entre une date de référence et une date cible.
     * Négatif si la cible est avant la référence.
     */
    public static function ecartJours(string $dateReference, string $dateCible): int
    {
        $ref = new DateTimeImmutable($dateReference);
        $cible = new DateTimeImmutable($dateCible);

        return (int) $ref->diff($cible)->format('%r%a');
    }

    /**
     * Somme des couverts confirmés pour un jour donné (AAAA-MM-JJ).
     */
    public static function couvertsReservesLeJour(PDO $pdo, string $jour): int
    {
        $sql = 'SELECT COALESCE(SUM(couverts), 0)
                FROM reservations
                WHERE statut = :statut
                  AND date_debut <= :jour
                  AND date_fin >= :jour';

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':statut' => 'confirmee',
            ':jour' => $jour,
        ]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * Contrôle R3 puis R4.
     * Retourne null si valide, sinon un message commençant par "R3 :" ou "R4 :".
     */
    public static function verifier(
        PDO $pdo,
        string $dateJour,
        string $dateDebut,
        string $dateFin,
        int $couvertsDemandes
    ): ?string {
        if (self::ecartJours($dateJour, $dateDebut) < self::DELAI_MIN_JOURS) {
            return 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
        }

        $courant = new DateTimeImmutable($dateDebut);
        $fin = new DateTimeImmutable($dateFin);

        while ($courant <= $fin) {
            $jour = $courant->format('Y-m-d');
            $dejaReserves = self::couvertsReservesLeJour($pdo, $jour);

            if ($dejaReserves + $couvertsDemandes > self::CAPACITE_JOUR) {
                return sprintf(
                    'R4 : capacité dépassée le %s (%d déjà réservés, %d demandés, max %d).',
                    $jour,
                    $dejaReserves,
                    $couvertsDemandes,
                    self::CAPACITE_JOUR
                );
            }

            $courant = $courant->modify('+1 day');
        }

        return null;
    }
}