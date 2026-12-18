<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

function rendreAccueil(PDO $pdo, ?string $message, string $type, array $saisie, string $dateJour): void
{
    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $type,
        'saisie' => $saisie,
        'dateJour' => $dateJour,
    ]);
}

function dateValide(string $texte): ?DateTimeImmutable
{
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $texte) !== 1) {
        return null;
    }
    if (!checkdate((int) substr($texte, 5, 2), (int) substr($texte, 8, 2), (int) substr($texte, 0, 4))) {
        return null;
    }

    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte, new DateTimeZone('UTC'));
    if ($date === false || $date->format('Y-m-d') !== $texte) {
        return null;
    }

    return $date;
}

function texteFormulaire(array $donnees, string $champ): string
{
    $valeur = $donnees[$champ] ?? '';

    return is_string($valeur) || is_numeric($valeur) ? (string) $valeur : '';
}

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    rendreAccueil($pdo, null, 'succes', [], '2026-03-02');
});

Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $client = trim(texteFormulaire($donnees, 'client'));
    $menu = texteFormulaire($donnees, 'menu');
    $couvertsTexte = trim(texteFormulaire($donnees, 'couverts'));
    $dateDebutTexte = texteFormulaire($donnees, 'date_debut');
    $dateFinTexte = texteFormulaire($donnees, 'date_fin');
    $dateJour = texteFormulaire($donnees, 'date_jour');
    $saisie = [
        'client' => texteFormulaire($donnees, 'client'),
        'menu' => $menu,
        'couverts' => texteFormulaire($donnees, 'couverts'),
        'date_debut' => $dateDebutTexte,
        'date_fin' => $dateFinTexte,
    ];

    $erreur = null;
    $prixCouvert = false;

    // R1 : valider toutes les saisies métier avant tout autre contrôle.
    if (mb_strlen($client, 'UTF-8') < 1 || mb_strlen($client, 'UTF-8') > 40) {
        $erreur = 'R1 : le nom du client doit contenir de 1 à 40 caractères.';
    } elseif (preg_match('/^[0-9]+$/', $couvertsTexte) !== 1
        || (int) $couvertsTexte < 1
        || (int) $couvertsTexte > 50) {
        $erreur = 'R1 : le nombre de couverts doit être un entier de 1 à 50.';
    } else {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        $prixCouvert = $stmt->fetchColumn();
        if ($prixCouvert === false) {
            $erreur = 'R1 : le menu indiqué est inconnu.';
        }
    }

    $dateDebut = null;
    $dateFin = null;
    $duree = 0;
    if ($erreur === null) {
        // R2 : vérifier le format, la réalité des dates, l'ordre et la durée.
        $dateDebut = dateValide($dateDebutTexte);
        $dateFin = dateValide($dateFinTexte);
        if ($dateDebut === null || $dateFin === null || $dateFinTexte < $dateDebutTexte) {
            $erreur = 'R2 : les dates doivent être valides et la fin ne peut pas précéder le début.';
        } else {
            $duree = (int) $dateDebut->diff($dateFin)->format('%a') + 1;
            if ($duree > 5) {
                $erreur = 'R2 : une réservation ne peut pas dépasser 5 jours.';
            }
        }
    }

    $ecart = 0;
    if ($erreur === null) {
        // R3 : date_jour est fournie par le formulaire, jamais lue sur le serveur.
        $dateReference = dateValide($dateJour);
        if ($dateReference === null) {
            $erreur = 'R3 : la date du jour doit être une date valide au format AAAA-MM-JJ.';
        } else {
            $ecart = (int) $dateReference->diff($dateDebut)->format('%r%a');
            if ($ecart < 2) {
                $erreur = 'R3 : le premier jour doit être au moins 2 jours après la date du jour.';
            }
        }
    }

    $couverts = (int) $couvertsTexte;
    if ($erreur === null) {
        // R4 : un seul jour dépassant la capacité suffit à refuser la réservation.
        $places = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );
        for ($jour = $dateDebut; $jour <= $dateFin; $jour = $jour->modify('+1 day')) {
            $places->execute([':jour' => $jour->format('Y-m-d')]);
            if ((int) $places->fetchColumn() + $couverts > 120) {
                $erreur = 'R4 : la capacité de 120 couverts par jour serait dépassée.';
                break;
            }
        }
    }

    if ($erreur !== null) {
        rendreAccueil($pdo, $erreur, 'erreur', $saisie, $dateJour);
        return;
    }

    // R5-R7 : base, majoration éventuelle, remise éventuelle, puis arrondi supérieur.
    $repas = $couverts * $duree;
    $montant = $repas * (int) $prixCouvert;
    if ($ecart >= 2 && $ecart <= 4) {
        $montant += intdiv($montant * 10, 100);
    }
    if ($repas >= 100) {
        $montant -= intdiv($montant * 10, 100);
    }
    $montant = intdiv($montant + 99, 100) * 100;

    $insert = $pdo->prepare(
        "INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, :montant, 'confirmee', :date_reservation)"
    );
    $insert->execute([
        ':client' => $client,
        ':menu' => $menu,
        ':couverts' => $couverts,
        ':date_debut' => $dateDebutTexte,
        ':date_fin' => $dateFinTexte,
        ':montant' => $montant,
        ':date_reservation' => $dateJour,
    ]);

    $message = 'Réservation confirmée. Montant : ' . number_format($montant, 0, '', ' ') . ' Ar.';
    rendreAccueil($pdo, $message, 'succes', [], $dateJour);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $pdo = Database::connexion();
    $donnees = Flight::request()->data->getData();
    $dateJour = texteFormulaire($donnees, 'date_jour');
    $dateReference = dateValide($dateJour);
    $erreur = null;

    $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $reservation = $stmt->fetch();

    if (preg_match('/^[0-9]+$/', $id) !== 1 || $reservation === false) {
        $erreur = 'R8 : le numéro de réservation est inconnu.';
    } elseif ($reservation['statut'] !== 'confirmee') {
        $erreur = 'R8 : cette réservation est déjà annulée.';
    } elseif ($dateReference === null) {
        $erreur = 'R8 : la date du jour doit être valide au format AAAA-MM-JJ.';
    } else {
        $dateDebut = dateValide($reservation['date_debut']);
        if ($dateDebut === null) {
            $erreur = 'R8 : la date de début de la réservation est invalide.';
        } else {
            $ecart = (int) $dateReference->diff($dateDebut)->format('%r%a');
            if ($ecart < 0) {
                $erreur = 'R8 : une réservation déjà commencée ne peut pas être annulée.';
            }
        }
    }

    if ($erreur !== null) {
        rendreAccueil($pdo, $erreur, 'erreur', [], $dateJour);
        return;
    }

    if ($ecart >= 7) {
        $pourcentage = 100;
    } elseif ($ecart >= 3) {
        $pourcentage = 50;
    } else {
        $pourcentage = 0;
    }
    $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

    $update = $pdo->prepare(
        "UPDATE reservations
         SET statut = 'annulee', date_annulation = :date_annulation, remboursement = :remboursement
         WHERE id = :id AND statut = 'confirmee'"
    );
    $update->execute([
        ':date_annulation' => $dateJour,
        ':remboursement' => $remboursement,
        ':id' => $id,
    ]);
    if ($update->rowCount() !== 1) {
        rendreAccueil($pdo, 'R8 : cette réservation ne peut plus être annulée.', 'erreur', [], $dateJour);
        return;
    }

    $message = 'Réservation annulée. Remboursement : '
        . number_format($remboursement, 0, '', ' ') . ' Ar (' . $pourcentage . ' %).';
    rendreAccueil($pdo, $message, 'succes', [], $dateJour);
});

Flight::route('POST /reserver', function() {
    
});

Flight::start();
