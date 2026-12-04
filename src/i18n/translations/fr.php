<?php
// Traductions françaises (langue par défaut)
return [
    'site_description' => "site4night - Lieux où passer la nuit en tente, 4x4 ou camping-car",

    // Noms des langues, affichés dans leur propre langue dans le sélecteur
    'languages' => [
        'fr' => 'Français',
        'en' => 'English',
    ],

    // Libellés des codes stockés en base de données
    'accommodation_types' => [
        'tent' => 'Tente',
        '4x4' => 'Véhicule 4x4',
        'campervan' => 'Camping-car',
    ],
    'amenities' => [
        'water' => 'Eau',
        'toilets' => 'Toilettes',
        'fire' => 'Feu autorisé',
        'electricity' => 'Électricité',
    ],
    'access_types' => [
        'paved' => 'Route goudronnée',
        'track' => 'Piste',
        'trail' => 'Sentier',
    ],
    'prices' => [
        'free' => 'Gratuit',
        'paid' => 'Payant',
    ],

    'header' => [
        'home' => 'Accueil',
        'spots' => 'Lieux',
        'create_spot' => 'Proposer un lieu',
        'login' => 'Connexion',
        'register' => 'Inscription',
        'language' => 'Langue',
        'change_language' => 'Changer',
    ],

    'footer' => [
        'course' => 'Un projet réalisé dans le cadre du cours ProgServ2 enseigné à la',
        'legal' => "La légalité d'un séjour n'est pas garantie : vérifiez toujours la réglementation locale.",
    ],

    'home' => [
        'title' => "Page d'accueil",
        'description' => "Trouvez et partagez des lieux où passer la nuit en tente, 4x4 ou camping-car en Suisse",
        'heading' => 'Où passer la nuit ce soir ?',
        'intro' => 'Une communauté de voyageurs référence, recherche et évalue des lieux pour dormir en tente, en 4x4 aménagé ou en camping-car.',
        'search_button' => 'Rechercher un lieu',
        'published_spots' => 'Lieux publiés',
        'no_spots' => 'Aucun lieu publié pour le moment.',
    ],

    'search' => [
        'title' => 'Rechercher un lieu',
        'description' => "Rechercher un lieu où passer la nuit par type d'hébergement, canton, équipements et prix",
        'heading' => 'Rechercher un lieu',
        'accommodation_type' => "Type d'hébergement",
        'canton' => 'Canton',
        'price' => 'Prix',
        'amenities' => 'Équipements',
        'all' => 'Tous',
        'submit' => 'Rechercher',
        'reset' => 'Réinitialiser',
        'result_one' => 'lieu trouvé',
        'result_many' => 'lieux trouvés',
        'no_results' => "Aucun lieu ne correspond à ces critères. Essayez d'enlever un filtre.",
    ],

    'spot' => [
        'back' => '← Retour à la recherche',
        'not_found_title' => 'Lieu introuvable',
        'not_found_text' => "Ce lieu n'existe pas ou n'est pas (encore) publié.",
        'no_reviews_yet' => "Pas encore d'avis",
        'reviews_count' => 'avis',
        'warning_label' => 'Attention :',
        'warning' => "site4night ne garantit pas qu'il est permis de passer la nuit à cet endroit. Vérifiez toujours la réglementation cantonale et communale, les zones protégées et les propriétés privées.",
        'description' => 'Description',
        'information' => 'Informations',
        'coordinates' => 'Coordonnées GPS',
        'altitude' => 'Altitude',
        'altitude_unknown' => 'Non renseignée',
        'access' => 'Accès',
        'accommodation_types' => "Types d'hébergement",
        'amenities' => 'Équipements',
        'no_amenities' => 'Aucun',
        'reviews' => 'Avis',
        'no_reviews' => 'Aucun avis pour le moment.',
        'deleted_user' => 'Utilisateur supprimé',
        'visited_on' => 'visite le',
    ],

    'spot_form' => [
        'title' => 'Proposer un lieu',
        'description' => 'Proposer un nouveau lieu où passer la nuit',
        'heading' => 'Proposer un lieu',
        'success' => 'Merci ! Votre lieu a été enregistré. Il sera visible après sa validation par un administrateur.',
        'errors_intro' => 'Le formulaire contient des erreurs :',
        'name' => 'Nom du lieu',
        'description_field' => 'Description',
        'latitude' => 'Latitude',
        'longitude' => 'Longitude',
        'altitude' => 'Altitude en mètres (facultatif)',
        'canton' => 'Canton',
        'choose_canton' => 'Choisir un canton',
        'access' => 'Accès',
        'choose_access' => 'Choisir un accès',
        'price' => 'Prix',
        'accommodation_types' => "Types d'hébergement (au moins un)",
        'amenities' => 'Équipements',
        'warning' => "Vérifiez qu'il est permis de passer la nuit à cet endroit. Le lieu sera publié seulement après sa validation par un administrateur.",
        'submit' => 'Proposer ce lieu',
        // Messages d'erreur : les limites (nombres) sont ajoutées par la page
        'errors' => [
            'name_length' => 'Le nom du lieu doit contenir entre',
            'description_length' => 'La description doit contenir entre',
            'characters' => 'caractères',
            'and' => 'et',
            'latitude' => 'La latitude doit être un nombre (avec un point) compris entre',
            'longitude' => 'La longitude doit être un nombre (avec un point) compris entre',
            'altitude' => "L'altitude doit être un nombre entier de mètres compris entre",
            'price' => 'Indiquez si le lieu est gratuit ou payant.',
            'canton' => 'Le canton est requis.',
            'access' => "Le type d'accès est requis.",
            'accommodation_types' => "Choisissez au moins un type d'hébergement.",
            'invalid' => 'Les données du lieu sont invalides.',
            'save' => "Une erreur est survenue lors de l'enregistrement du lieu. Veuillez réessayer.",
        ],
    ],
];
