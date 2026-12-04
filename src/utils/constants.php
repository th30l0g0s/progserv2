<?php
// Codes autorisés pour les listes fixes
// (même principe que `constants.php` du cours ProgServ2, chapitre 5).
//
// Seul le code est enregistré en base de données. Le libellé affiché dépend de
// la langue : il se trouve dans les fichiers de traduction
// (src/i18n/translations/fr.php et en.php), sous la même clé.

// Types d'hébergement (table `accommodation_types`)
const ACCOMMODATION_TYPE_CODES = ['tent', '4x4', 'campervan'];

// Équipements (table `amenities`)
const AMENITY_CODES = ['water', 'toilets', 'fire', 'electricity'];

// Filtre de prix (page de recherche et formulaire)
const PRICE_CODES = ['free', 'paid'];

// Les types d'accès (paved, track, trail) sont lus dans la base de données
// avec ReferencesManager::getAccessTypeCodes().
