<?php

namespace Reviews;

interface ReviewsManagerInterface {
    public function getReviewsBySpotId(int $spotId): array;
    public function getAverageRating(array $reviews): ?float;
}
