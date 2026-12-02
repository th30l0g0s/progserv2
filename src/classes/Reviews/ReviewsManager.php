<?php

namespace Reviews;

require_once __DIR__ . '/../../utils/autoloader.php';

use Database;

class ReviewsManager implements ReviewsManagerInterface {
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    // Avis d'un lieu, les plus récents d'abord
    public function getReviewsBySpotId(int $spotId): array {
        // Définition de la requête SQL
        $sql = "SELECT * FROM reviews WHERE spot_id = :spot_id ORDER BY created_at DESC";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':spot_id', $spotId);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération des avis
        $reviews = $stmt->fetchAll();

        // Transformation des tableaux associatifs en objets Review
        $reviews = array_map(function ($reviewData) {
            return new Review(
                $reviewData['id'],
                $reviewData['rating'],
                $reviewData['comment'],
                new \DateTime($reviewData['visit_date']),
                new \DateTime($reviewData['created_at']),
                $reviewData['user_id'],
                $reviewData['spot_id']
            );
        }, $reviews);

        return $reviews;
    }

    /**
     * Calcule la note moyenne d'une liste d'avis, arrondie à une décimale.
     * Renvoie `null` s'il n'y a aucun avis.
     *
     * La moyenne est calculée en PHP (et non avec `AVG()` en SQL, qui n'est pas
     * enseigné dans le cours). Elle n'est jamais stockée en base de données.
     */
    public function getAverageRating(array $reviews): ?float {
        if (count($reviews) === 0) {
            return null;
        }

        $total = 0;

        foreach ($reviews as $review) {
            $total += $review->getRating();
        }

        return round($total / count($reviews), 1);
    }
}
