<?php
$modeles = [
    'bike5' => [
        'nom' => 'Bike5',
        'categorie' => 'Modèle urbain • Bike5',
        'tag' => 'Le nouveau modèle',
        'prix' => '2 400 €',
        'image' => 'bike5.jpeg',
        'alt' => 'Vélo électrique Smartbike Bike5 rouge bordeaux',
        'accroche' => "L'électrique qui transforme vos trajets en moments de liberté.",
        'description' => "Conçu pour les trajets quotidiens en ville, le Bike5 associe une assistance électrique fluide, une batterie intégrée discrète et une posture confortable.",
        'specs' => [
            'Autonomie' => "Jusqu'à 80 km",
            'Vitesse maximale' => '25 km/h',
            'Poids' => '19,5 kg',
            'Batterie' => 'Lithium-ion 500 Wh intégrée au cadre',
            'Temps de charge' => '3 h 30',
        ],
    ],
    'bikeone' => [
        'nom' => 'BikeOne',
        'categorie' => 'Le quotidien revisité • BikeOne',
        'tag' => 'Le quotidien revisité',
        'prix' => '2 290 €',
        'image' => 'bikeone.jpeg',
        'alt' => 'Vélo électrique Smartbike BikeOne bleu',
        'accroche' => 'La ville en toute liberté au quotidien.',
        'description' => "Pensé pour la ville en toute liberté au quotidien, le BikeOne combine maniabilité, assise confortable et panier pratique pour vos déplacements.",
        'specs' => [
            'Autonomie' => "Jusqu'à 70 km",
            'Vitesse maximale' => '25 km/h',
            'Poids' => '18,8 kg',
            'Batterie' => 'Lithium-ion 450 Wh intégrée au cadre',
            'Temps de charge' => '3 h 00',
        ],
    ],
    'bike22' => [
        'nom' => 'Bike22',
        'categorie' => "L'esprit d'aventure • Bike22",
        'tag' => "L'esprit d'aventure",
        'prix' => '1 400 €',
        'image' => 'bike22.jpeg',
        'alt' => 'Vélo électrique Smartbike Bike22 vert',
        'accroche' => 'Pour suivre votre propre voie, sur route ou sur chemin.',
        'description' => "Conçu pour suivre votre propre voie sur route ou sur chemin, le Bike22 offre une géométrie polyvalente et une bonne stabilité sur parcours variés.",
        'specs' => [
            'Autonomie' => "Jusqu'à 65 km",
            'Vitesse maximale' => '25 km/h',
            'Poids' => '20,2 kg',
            'Batterie' => 'Lithium-ion 420 Wh intégrée',
            'Temps de charge' => '3 h 15',
        ],
    ],
    'bikefirst' => [
        'nom' => 'BikeFirst',
        'categorie' => "Le début de l'histoire • BikeFirst",
        'tag' => "Le début de l'histoire",
        'prix' => '640 €',
        'image' => 'bikefirst.jpeg',
        'alt' => 'Vélo Smartbike BikeFirst beige',
        'accroche' => "L'essentiel, tout simplement.",
        'description' => "L'essentiel, tout simplement : un vélo urbain accessible, léger et facile à prendre en main pour découvrir la mobilité douce au quotidien.",
        'specs' => [
            'Autonomie' => 'Usage urbain quotidien',
            'Vitesse maximale' => 'Selon allure du cycliste',
            'Poids' => '15,4 kg',
            'Batterie' => 'Modèle mécanique sans batterie',
            'Temps de charge' => 'Aucun',
        ],
    ],
];
$cleModele = isset($_GET['modele']) ? strtolower(trim($_GET['modele'])) : 'bike5';
$veloCourant = $modeles[$cleModele] ?? $modeles['bike5'];
$cleActive = isset($modeles[$cleModele]) ? $cleModele : 'bike5';

?>