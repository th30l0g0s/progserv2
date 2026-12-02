<?php
// Libellés affichés pour les codes stockés en base de données
// (même principe que `constants.php` du cours ProgServ2, chapitre 5).
//
// Seul le code (clé) est enregistré en base ; le libellé (valeur) sert à
// l'affichage. Ces libellés seront remplacés par les fichiers de traduction
// lors de l'étape multilingue (i18n).

// Types d'hébergement (table `accommodation_types`)
const ACCOMMODATION_TYPES = [
    'tent' => 'Tente',
    '4x4' => 'Véhicule 4x4',
    'campervan' => 'Camping-car',
];

// Équipements (table `amenities`)
const AMENITIES = [
    'water' => 'Eau',
    'toilets' => 'Toilettes',
    'fire' => 'Feu autorisé',
    'electricity' => 'Électricité',
];

// Types d'accès (table `access_types`)
const ACCESS_TYPES = [
    'paved' => 'Route goudronnée',
    'track' => 'Piste',
    'trail' => 'Sentier',
];

// Filtre de prix de la page de recherche
const PRICE_FILTERS = [
    'free' => 'Gratuit',
    'paid' => 'Payant',
];
