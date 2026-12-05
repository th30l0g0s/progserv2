<?php

namespace Spots;

class Spot {
    // Statuts possibles d'un lieu
    const STATUS_PENDING = 'pending';
    const STATUS_PUBLISHED = 'published';
    const STATUS_REFUSED = 'refused';

    // Règles de validation, utilisées par le constructeur (côté serveur) et
    // par les attributs du formulaire (côté client : minlength, maxlength…)
    const NAME_MIN_LENGTH = 3;
    const NAME_MAX_LENGTH = 100;
    const DESCRIPTION_MIN_LENGTH = 10;
    const DESCRIPTION_MAX_LENGTH = 2000;

    // Limites de la Suisse (coordonnées GPS en degrés décimaux)
    const LATITUDE_MIN = 45.8;
    const LATITUDE_MAX = 47.9;
    const LONGITUDE_MIN = 5.9;
    const LONGITUDE_MAX = 10.5;

    // Altitude en mètres : de 0 au point culminant de la Suisse (pointe Dufour)
    const ALTITUDE_MIN = 0;
    const ALTITUDE_MAX = 4634;

    // Motif de refus (colonne VARCHAR(500))
    const REFUSAL_REASON_MAX_LENGTH = 500;

    // Propriétés privées pour assurer l'encapsulation
    private ?int $id;
    private string $name;
    private string $description;
    private float $latitude;
    private float $longitude;
    private ?int $altitude;
    private bool $isFree;
    private string $cantonCode;
    private int $accessTypeId;
    private string $status;
    private ?string $refusalReason;
    private ?int $userId;

    // Codes des types d'hébergement et des équipements du lieu
    // (tables de liaison `spot_accommodation_types` et `spot_amenities`)
    // Ex. : ['tent', '4x4'] et ['water', 'fire']
    private array $accommodationTypes = [];
    private array $amenities = [];

    // Constructeur pour initialiser l'objet.
    // Comme la classe `Tool` du cours (chapitre 4), il vérifie les données et
    // lève une exception `InvalidArgumentException` si l'une d'elles n'est pas
    // valide : un objet Spot ne peut donc jamais contenir de données invalides.
    public function __construct(
        ?int $id,
        string $name,
        string $description,
        float $latitude,
        float $longitude,
        ?int $altitude,
        bool $isFree,
        string $cantonCode,
        int $accessTypeId,
        string $status,
        ?string $refusalReason,
        ?int $userId
    ) {
        // Vérification des données
        if (empty($name)) {
            throw new \InvalidArgumentException("Le nom du lieu est requis.");
        } else if (strlen($name) < self::NAME_MIN_LENGTH) {
            throw new \InvalidArgumentException("Le nom du lieu doit contenir au moins " . self::NAME_MIN_LENGTH . " caractères.");
        } else if (strlen($name) > self::NAME_MAX_LENGTH) {
            throw new \InvalidArgumentException("Le nom du lieu doit contenir au maximum " . self::NAME_MAX_LENGTH . " caractères.");
        }

        if (empty($description)) {
            throw new \InvalidArgumentException("La description est requise.");
        } else if (strlen($description) < self::DESCRIPTION_MIN_LENGTH) {
            throw new \InvalidArgumentException("La description doit contenir au moins " . self::DESCRIPTION_MIN_LENGTH . " caractères.");
        } else if (strlen($description) > self::DESCRIPTION_MAX_LENGTH) {
            throw new \InvalidArgumentException("La description doit contenir au maximum " . self::DESCRIPTION_MAX_LENGTH . " caractères.");
        }

        if ($latitude < self::LATITUDE_MIN || $latitude > self::LATITUDE_MAX) {
            throw new \InvalidArgumentException("La latitude doit être comprise entre " . self::LATITUDE_MIN . " et " . self::LATITUDE_MAX . " (Suisse).");
        }

        if ($longitude < self::LONGITUDE_MIN || $longitude > self::LONGITUDE_MAX) {
            throw new \InvalidArgumentException("La longitude doit être comprise entre " . self::LONGITUDE_MIN . " et " . self::LONGITUDE_MAX . " (Suisse).");
        }

        // L'altitude est facultative (null = non renseignée)
        if ($altitude !== null && ($altitude < self::ALTITUDE_MIN || $altitude > self::ALTITUDE_MAX)) {
            throw new \InvalidArgumentException("L'altitude doit être comprise entre " . self::ALTITUDE_MIN . " et " . self::ALTITUDE_MAX . " mètres.");
        }

        if (!in_array($status, [self::STATUS_PENDING, self::STATUS_PUBLISHED, self::STATUS_REFUSED])) {
            throw new \InvalidArgumentException("Le statut du lieu est invalide.");
        }

        // Même règle que la contrainte CHECK de la base de données
        if ($status === self::STATUS_REFUSED && empty($refusalReason)) {
            throw new \InvalidArgumentException("Le motif de refus est requis pour un lieu refusé.");
        }

        // Initialisation des propriétés
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->altitude = $altitude;
        $this->isFree = $isFree;
        $this->cantonCode = $cantonCode;
        $this->accessTypeId = $accessTypeId;
        $this->status = $status;
        $this->refusalReason = $refusalReason;
        $this->userId = $userId;
    }

    // Getters pour accéder aux propriétés
    public function getId(): ?int {
        return $this->id;
    }

    public function getName(): string {
        return $this->name;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function getLatitude(): float {
        return $this->latitude;
    }

    public function getLongitude(): float {
        return $this->longitude;
    }

    public function getAltitude(): ?int {
        return $this->altitude;
    }

    public function isFree(): bool {
        return $this->isFree;
    }

    public function getCantonCode(): string {
        return $this->cantonCode;
    }

    public function getAccessTypeId(): int {
        return $this->accessTypeId;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function getRefusalReason(): ?string {
        return $this->refusalReason;
    }

    public function getUserId(): ?int {
        return $this->userId;
    }

    public function getAccommodationTypes(): array {
        return $this->accommodationTypes;
    }

    public function getAmenities(): array {
        return $this->amenities;
    }

    // Setters utilisés par SpotsManager après lecture des tables de liaison
    public function setAccommodationTypes(array $accommodationTypes): void {
        $this->accommodationTypes = $accommodationTypes;
    }

    public function setAmenities(array $amenities): void {
        $this->amenities = $amenities;
    }
}
