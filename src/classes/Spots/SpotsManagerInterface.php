<?php

namespace Spots;

interface SpotsManagerInterface {
    public function getPublishedSpots(): array;
    public function searchPublishedSpots(?string $accommodationType, ?string $cantonCode, array $amenities, ?string $price): array;
    public function getSpotById(int $id): ?Spot;
    public function addSpot(Spot $spot): int;
}
