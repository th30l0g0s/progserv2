<?php

namespace Spots;

require_once __DIR__ . '/../../utils/autoloader.php';

use Database;

class SpotsManager implements SpotsManagerInterface {
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    public function getPublishedSpots(): array {
        // Définition de la requête SQL : lieux publiés, les plus récents d'abord
        $sql = "SELECT * FROM spots WHERE status = :status ORDER BY created_at DESC";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':status', Spot::STATUS_PUBLISHED);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération de tous les lieux publiés
        $spots = $stmt->fetchAll();

        // Transformation des tableaux associatifs en objets Spot
        $spots = array_map(function ($spotData) {
            return $this->createSpot($spotData);
        }, $spots);

        return $spots;
    }

    public function getSpotById(int $id): ?Spot {
        // Définition de la requête SQL pour récupérer un lieu
        $sql = "SELECT * FROM spots WHERE id = :id";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec le paramètre
        $stmt->bindValue(':id', $id);

        // Exécution de la requête SQL
        $stmt->execute();

        // Récupération du lieu (false s'il n'existe pas)
        $spotData = $stmt->fetch();

        if (!$spotData) {
            return null;
        }

        return $this->createSpot($spotData);
    }

    // Crée un objet Spot à partir d'une ligne de la table `spots`
    private function createSpot(array $spotData): Spot {
        return new Spot(
            $spotData['id'],
            $spotData['name'],
            $spotData['description'],
            $spotData['latitude'],
            $spotData['longitude'],
            $spotData['altitude'],
            $spotData['is_free'],
            $spotData['canton_code'],
            $spotData['access_type_id'],
            $spotData['status'],
            $spotData['refusal_reason'],
            $spotData['user_id']
        );
    }
}
