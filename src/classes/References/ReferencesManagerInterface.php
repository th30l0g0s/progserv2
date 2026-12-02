<?php

namespace References;

interface ReferencesManagerInterface {
    public function getCantons(): array;
    public function getAccessTypeCodes(): array;
    public function getAccommodationTypeCodes(): array;
    public function getAmenityCodes(): array;
}
