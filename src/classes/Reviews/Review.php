<?php

namespace Reviews;

class Review {
    // Note minimale et maximale d'un avis
    const MIN_RATING = 1;
    const MAX_RATING = 5;

    // Propriétés privées pour assurer l'encapsulation
    private ?int $id;
    private int $rating;
    private string $comment;
    private \DateTime $visitDate;
    private ?\DateTime $createdAt;
    private int $userId;
    private int $spotId;

    // Constructeur pour initialiser l'objet
    // (la validation des données sera ajoutée avec le formulaire « Rédiger un avis »)
    public function __construct(?int $id, int $rating, string $comment, \DateTime $visitDate, ?\DateTime $createdAt, int $userId, int $spotId) {
        $this->id = $id;
        $this->rating = $rating;
        $this->comment = $comment;
        $this->visitDate = $visitDate;
        $this->createdAt = $createdAt;
        $this->userId = $userId;
        $this->spotId = $spotId;
    }

    // Getters pour accéder aux propriétés
    public function getId(): ?int {
        return $this->id;
    }

    public function getRating(): int {
        return $this->rating;
    }

    public function getComment(): string {
        return $this->comment;
    }

    public function getVisitDate(): \DateTime {
        return $this->visitDate;
    }

    public function getCreatedAt(): ?\DateTime {
        return $this->createdAt;
    }

    public function getUserId(): int {
        return $this->userId;
    }

    public function getSpotId(): int {
        return $this->spotId;
    }
}
