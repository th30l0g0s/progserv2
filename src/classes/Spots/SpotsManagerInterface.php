<?php

namespace Spots;

interface SpotsManagerInterface {
    public function getPublishedSpots(): array;
    public function getSpotById(int $id): ?Spot;
}
