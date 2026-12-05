<?php

namespace Spots;

interface SpotsManagerInterface {
    public function getPublishedSpots(): array;
    public function searchPublishedSpots(?string $accommodationType, ?string $cantonCode, array $amenities, ?string $price): array;
    public function getSpotById(int $id): ?Spot;
    public function addSpot(Spot $spot): int;
    public function getPendingSpots(): array;
    public function publishSpot(int $id): void;
    public function refuseSpot(int $id, string $reason): void;
}
