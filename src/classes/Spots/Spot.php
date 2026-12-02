<?php

namespace Spots;

class Spot {
    // Statuts possibles d'un lieu
    const STATUS_PENDING = 'pending';
    const STATUS_PUBLISHED = 'published';
    const STATUS_REFUSED = 'refused';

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

    // Constructeur pour initialiser l'objet
    // (la validation des données sera ajoutée avec le formulaire « Proposer un lieu »)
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
}
