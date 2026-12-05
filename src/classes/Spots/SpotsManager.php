<?php

namespace Spots;

require_once __DIR__ . '/../../utils/autoloader.php';

use Database;
use References\ReferencesManager;

class SpotsManager implements SpotsManagerInterface {
    private $database;

    // Correspondances [id => code] des tables de référence, lues une seule fois
    private $accommodationTypeCodes;
    private $amenityCodes;

    public function __construct() {
        $this->database = new Database();

        $referencesManager = new ReferencesManager();
        $this->accommodationTypeCodes = $referencesManager->getAccommodationTypeCodes();
        $this->amenityCodes = $referencesManager->getAmenityCodes();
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

    /**
     * Recherche parmi les lieux publiés.
     *
     * Chaque filtre est facultatif : `null` (ou un tableau vide pour les
     * équipements) signifie « pas de filtre ».
     *
     * Le filtrage est fait en PHP et non en SQL : filtrer sur les types
     * d'hébergement et les équipements en SQL demanderait des jointures (`JOIN`),
     * qui ne sont pas enseignées dans le cours.
     *
     * @param ?string $accommodationType Code du type d'hébergement (ex. 'tent').
     * @param ?string $cantonCode Code du canton (ex. 'VD').
     * @param array $amenities Codes des équipements exigés (ex. ['water', 'fire']).
     * @param ?string $price 'free' (gratuit) ou 'paid' (payant).
     */
    public function searchPublishedSpots(?string $accommodationType, ?string $cantonCode, array $amenities, ?string $price): array {
        $spots = $this->getPublishedSpots();

        $results = [];

        foreach ($spots as $spot) {
            // Par défaut, le lieu correspond ; chaque filtre peut l'exclure
            $matches = true;

            // Type d'hébergement : le lieu doit le proposer
            if ($accommodationType !== null && !in_array($accommodationType, $spot->getAccommodationTypes())) {
                $matches = false;
            }

            // Canton : doit correspondre
            if ($cantonCode !== null && $spot->getCantonCode() !== $cantonCode) {
                $matches = false;
            }

            // Prix : gratuit ou payant
            if ($price === 'free' && !$spot->isFree()) {
                $matches = false;
            }

            if ($price === 'paid' && $spot->isFree()) {
                $matches = false;
            }

            // Équipements : le lieu doit les avoir TOUS
            foreach ($amenities as $amenity) {
                if (!in_array($amenity, $spot->getAmenities())) {
                    $matches = false;
                }
            }

            // Le lieu est gardé seulement s'il passe tous les filtres
            if ($matches) {
                $results[] = $spot;
            }
        }

        return $results;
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

    /**
     * Lieux en attente de validation, les plus anciens d'abord
     * (page de modération réservée aux administrateurs).
     */
    public function getPendingSpots(): array {
        $sql = "SELECT * FROM spots WHERE status = :status ORDER BY created_at ASC";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':status', Spot::STATUS_PENDING);
        $stmt->execute();

        $spots = $stmt->fetchAll();

        return array_map(function ($spotData) {
            return $this->createSpot($spotData);
        }, $spots);
    }

    // Publie un lieu en attente (le motif de refus éventuel est effacé)
    public function publishSpot(int $id): void {
        $sql = "UPDATE spots SET status = :status, refusal_reason = NULL WHERE id = :id AND status = :pending";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':status', Spot::STATUS_PUBLISHED);
        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':pending', Spot::STATUS_PENDING);
        $stmt->execute();
    }

    // Refuse un lieu en attente, avec un motif (obligatoire, contrainte CHECK)
    public function refuseSpot(int $id, string $reason): void {
        $sql = "UPDATE spots SET status = :status, refusal_reason = :reason WHERE id = :id AND status = :pending";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':status', Spot::STATUS_REFUSED);
        $stmt->bindValue(':reason', $reason);
        $stmt->bindValue(':id', $id);
        $stmt->bindValue(':pending', Spot::STATUS_PENDING);
        $stmt->execute();
    }

    /**
     * Ajoute un lieu, avec ses types d'hébergement et ses équipements.
     * Renvoie l'identifiant du nouveau lieu.
     *
     * Toutes les valeurs sont liées avec `bindValue()` (requêtes préparées) :
     * même un nom comme `'); DROP TABLE spots; --` est enregistré comme du
     * simple texte, sans modifier la requête (protection contre l'injection SQL).
     */
    public function addSpot(Spot $spot): int {
        // Définition de la requête SQL pour ajouter un lieu
        $sql = "INSERT INTO spots (
            name,
            description,
            latitude,
            longitude,
            altitude,
            is_free,
            status,
            user_id,
            canton_code,
            access_type_id
        ) VALUES (
            :name,
            :description,
            :latitude,
            :longitude,
            :altitude,
            :is_free,
            :status,
            :user_id,
            :canton_code,
            :access_type_id
        )";

        // Préparation de la requête SQL
        $stmt = $this->database->getPdo()->prepare($sql);

        // Lien avec les paramètres
        $stmt->bindValue(':name', $spot->getName());
        $stmt->bindValue(':description', $spot->getDescription());
        $stmt->bindValue(':latitude', $spot->getLatitude());
        $stmt->bindValue(':longitude', $spot->getLongitude());
        $stmt->bindValue(':altitude', $spot->getAltitude());
        // BOOLEAN est un nombre en MariaDB : 1 (vrai) ou 0 (faux)
        $stmt->bindValue(':is_free', $spot->isFree() ? 1 : 0);
        $stmt->bindValue(':status', $spot->getStatus());
        $stmt->bindValue(':user_id', $spot->getUserId());
        $stmt->bindValue(':canton_code', $spot->getCantonCode());
        $stmt->bindValue(':access_type_id', $spot->getAccessTypeId());

        // Exécution de la requête SQL pour ajouter le lieu
        $stmt->execute();

        // Récupération de l'identifiant du lieu ajouté
        $spotId = $this->database->getPdo()->lastInsertId();

        // Ajout des lignes dans les tables de liaison
        foreach ($spot->getAccommodationTypes() as $code) {
            $this->addLink("spot_accommodation_types", "accommodation_type_id", $spotId, $this->getIdFromCode($this->accommodationTypeCodes, $code));
        }

        foreach ($spot->getAmenities() as $code) {
            $this->addLink("spot_amenities", "amenity_id", $spotId, $this->getIdFromCode($this->amenityCodes, $code));
        }

        // Retour de l'identifiant du lieu ajouté
        return $spotId;
    }

    // Ajoute une ligne dans une table de liaison (ex. : spot_amenities).
    // Le nom de la table et de la colonne n'est jamais une saisie de
    // l'utilisateur : il est écrit en dur dans addSpot() ci-dessus. Les
    // valeurs, elles, sont liées avec bindValue().
    private function addLink(string $table, string $column, int $spotId, int $referenceId): void {
        $sql = "INSERT INTO $table (spot_id, $column) VALUES (:spot_id, :reference_id)";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':spot_id', $spotId);
        $stmt->bindValue(':reference_id', $referenceId);
        $stmt->execute();
    }

    // Cherche l'identifiant correspondant à un code dans un tableau [id => code].
    // Ex. : [1 => 'tent', 2 => '4x4'] et '4x4' → 2
    private function getIdFromCode(array $codes, string $code): int {
        foreach ($codes as $id => $value) {
            if ($value === $code) {
                return $id;
            }
        }

        throw new \InvalidArgumentException("Code inconnu : " . $code);
    }

    // Crée un objet Spot complet à partir d'une ligne de la table `spots`
    private function createSpot(array $spotData): Spot {
        $spot = new Spot(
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

        // Ajout des types d'hébergement et des équipements (tables de liaison)
        $spot->setAccommodationTypes($this->getAccommodationTypesOfSpot($spot->getId()));
        $spot->setAmenities($this->getAmenitiesOfSpot($spot->getId()));

        return $spot;
    }

    // Codes des types d'hébergement d'un lieu. Ex. : ['tent', '4x4']
    private function getAccommodationTypesOfSpot(int $spotId): array {
        $sql = "SELECT accommodation_type_id FROM spot_accommodation_types WHERE spot_id = :spot_id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':spot_id', $spotId);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $codes = [];

        foreach ($rows as $row) {
            // L'identifiant est converti en code grâce à la table de référence
            $codes[] = $this->accommodationTypeCodes[$row['accommodation_type_id']];
        }

        return $codes;
    }

    // Codes des équipements d'un lieu. Ex. : ['water', 'fire']
    private function getAmenitiesOfSpot(int $spotId): array {
        $sql = "SELECT amenity_id FROM spot_amenities WHERE spot_id = :spot_id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':spot_id', $spotId);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $codes = [];

        foreach ($rows as $row) {
            $codes[] = $this->amenityCodes[$row['amenity_id']];
        }

        return $codes;
    }
}
