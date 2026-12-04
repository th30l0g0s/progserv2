<?php
// Traductions anglaises
return [
    'site_description' => "site4night - Places to spend the night in a tent, 4x4 or campervan",

    // Noms des langues, affichés dans leur propre langue dans le sélecteur
    'languages' => [
        'fr' => 'Français',
        'en' => 'English',
    ],

    // Libellés des codes stockés en base de données
    'accommodation_types' => [
        'tent' => 'Tent',
        '4x4' => '4x4 vehicle',
        'campervan' => 'Campervan',
    ],
    'amenities' => [
        'water' => 'Water',
        'toilets' => 'Toilets',
        'fire' => 'Fire allowed',
        'electricity' => 'Electricity',
    ],
    'access_types' => [
        'paved' => 'Paved road',
        'track' => 'Dirt track',
        'trail' => 'Trail',
    ],
    'prices' => [
        'free' => 'Free',
        'paid' => 'Paid',
    ],

    'header' => [
        'home' => 'Home',
        'spots' => 'Places',
        'create_spot' => 'Suggest a place',
        'login' => 'Log in',
        'register' => 'Sign up',
        'language' => 'Language',
        'change_language' => 'Change',
    ],

    'footer' => [
        'course' => 'A project carried out as part of the ProgServ2 course taught at',
        'legal' => 'Staying overnight is not guaranteed to be legal: always check local regulations.',
    ],

    'home' => [
        'title' => 'Home',
        'description' => 'Find and share places to spend the night in a tent, 4x4 or campervan in Switzerland',
        'heading' => 'Where to spend the night tonight?',
        'intro' => 'A community of travellers lists, searches and rates places to sleep in a tent, a converted 4x4 or a campervan.',
        'search_button' => 'Find a place',
        'published_spots' => 'Published places',
        'no_spots' => 'No published places yet.',
    ],

    'search' => [
        'title' => 'Find a place',
        'description' => 'Find a place to spend the night by accommodation type, canton, amenities and price',
        'heading' => 'Find a place',
        'accommodation_type' => 'Accommodation type',
        'canton' => 'Canton',
        'price' => 'Price',
        'amenities' => 'Amenities',
        'all' => 'All',
        'submit' => 'Search',
        'reset' => 'Reset',
        'result_one' => 'place found',
        'result_many' => 'places found',
        'no_results' => 'No place matches these criteria. Try removing a filter.',
    ],

    'spot' => [
        'back' => '← Back to search',
        'not_found_title' => 'Place not found',
        'not_found_text' => 'This place does not exist or is not published (yet).',
        'no_reviews_yet' => 'No reviews yet',
        'reviews_count' => 'reviews',
        'warning_label' => 'Warning:',
        'warning' => 'site4night does not guarantee that you are allowed to spend the night here. Always check cantonal and municipal regulations, protected areas and private property.',
        'description' => 'Description',
        'information' => 'Information',
        'coordinates' => 'GPS coordinates',
        'altitude' => 'Altitude',
        'altitude_unknown' => 'Not specified',
        'access' => 'Access',
        'accommodation_types' => 'Accommodation types',
        'amenities' => 'Amenities',
        'no_amenities' => 'None',
        'reviews' => 'Reviews',
        'no_reviews' => 'No reviews yet.',
        'deleted_user' => 'Deleted user',
        'visited_on' => 'visited on',
    ],

    'spot_form' => [
        'title' => 'Suggest a place',
        'description' => 'Suggest a new place to spend the night',
        'heading' => 'Suggest a place',
        'success' => 'Thank you! Your place has been saved. It will be visible once an administrator has approved it.',
        'errors_intro' => 'The form contains errors:',
        'name' => 'Name of the place',
        'description_field' => 'Description',
        'latitude' => 'Latitude',
        'longitude' => 'Longitude',
        'altitude' => 'Altitude in metres (optional)',
        'canton' => 'Canton',
        'choose_canton' => 'Choose a canton',
        'access' => 'Access',
        'choose_access' => 'Choose an access type',
        'price' => 'Price',
        'accommodation_types' => 'Accommodation types (at least one)',
        'amenities' => 'Amenities',
        'warning' => 'Check that you are allowed to spend the night here. The place will only be published once an administrator has approved it.',
        'submit' => 'Suggest this place',
        // Messages d'erreur : les limites (nombres) sont ajoutées par la page
        'errors' => [
            'name_length' => 'The name of the place must contain between',
            'description_length' => 'The description must contain between',
            'characters' => 'characters',
            'and' => 'and',
            'latitude' => 'The latitude must be a number (with a dot) between',
            'longitude' => 'The longitude must be a number (with a dot) between',
            'altitude' => 'The altitude must be a whole number of metres between',
            'price' => 'Please state whether the place is free or paid.',
            'canton' => 'The canton is required.',
            'access' => 'The access type is required.',
            'accommodation_types' => 'Choose at least one accommodation type.',
            'invalid' => 'The data of the place is invalid.',
            'save' => 'An error occurred while saving the place. Please try again.',
        ],
    ],
];
