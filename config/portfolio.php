<?php

/*
|--------------------------------------------------------------------------
| Contenu du portfolio
|--------------------------------------------------------------------------
|
| Tout le contenu du site se modifie ici, sans toucher au HTML.
|
| ➜ AJOUTER UN PROJET : copie un bloc de la liste 'projects' plus bas,
|   colle-le où tu veux (l'ordre = l'ordre d'affichage) et modifie-le.
|   Les images vont dans public/assets/img/projects/ .
|   Sans image, une couverture animée est générée automatiquement
|   avec le titre et la couleur ('color') du projet.
|
| Après modification, si le site est en cache : php artisan config:clear
|
*/

return [

    'profile' => [
        'first_name' => 'Wassilatou',
        'last_name'  => 'TONGUI',
        'role'       => 'Développeuse Full-Stack',
        'roles'      => ['Développeuse Full-Stack', 'Designer UI / UX', 'Créatrice d’expériences web'],
        'location'   => 'Cotonou, Bénin',
        'timezone'   => 'Africa/Porto-Novo',
        'city'       => 'Cotonou',
        'email'      => 'wassilatongui10@gmail.com',
        'phone'      => '+229 01 43 52 72 37',
        'phone_raw'  => '+2290143527237',
        'available'  => true,
        'cv'         => 'assets/img/CV_Wassilatou.pdf',
        'photo_hero' => 'assets/img/profile/wa.png',
        'photo'      => 'assets/img/profile/wassi.jpg',
        'intro'      => 'Je conçois et développe des sites et applications web performants, sécurisés et soignés — du premier croquis Figma jusqu’à la mise en production.',
        'statement'  => 'Passionnée par le développement web et les systèmes informatiques, je transforme les idées en solutions numériques concrètes. J’aime les interfaces qui ont du caractère, le code propre qui tient la route, et les produits qui servent vraiment les gens qui les utilisent.',
    ],

    'socials' => [
        ['name' => 'GitHub',    'icon' => 'bi-github',    'url' => 'https://github.com/10wassi'],
        ['name' => 'LinkedIn',  'icon' => 'bi-linkedin',  'url' => 'https://www.linkedin.com/in/wassilatou-tongui-999a92294'],
        ['name' => 'WhatsApp',  'icon' => 'bi-whatsapp',  'url' => 'https://wa.me/22943527237'],
        ['name' => 'Facebook',  'icon' => 'bi-facebook',  'url' => 'https://web.facebook.com/wassilatou.tongui'],
    ],

    'stats' => [
        ['value' => 4, 'suffix' => '+', 'label' => 'années à coder'],
        ['value' => 1, 'suffix' => '',  'label' => 'hackathon remporté'],
        ['value' => 2, 'suffix' => '',  'label' => 'certifications'],
    ],

    // Défile dans le bandeau animé
    'stack' => ['React', 'Laravel', 'PHP', 'JavaScript', 'Three.js', 'GSAP', 'HTML5', 'CSS3', 'Bootstrap', 'WordPress', 'MySQL', 'Figma', 'Git'],

    'skills' => [
        ['group' => 'Front-end', 'icon' => 'bi-window-stack', 'items' => [
            ['name' => 'HTML & CSS', 'level' => 100],
            ['name' => 'React', 'level' => 95],
            ['name' => 'JavaScript', 'level' => 90],
            ['name' => 'Bootstrap', 'level' => 95],
        ]],
        ['group' => 'Back-end', 'icon' => 'bi-hdd-stack', 'items' => [
            ['name' => 'Laravel & PHP', 'level' => 90],
            ['name' => 'MySQL', 'level' => 85],
        ]],
        ['group' => 'CMS & Design', 'icon' => 'bi-vector-pen', 'items' => [
            ['name' => 'WordPress', 'level' => 88],
            ['name' => 'UI / UX (Figma)', 'level' => 80],
        ]],
    ],

    'services' => [
        ['title' => 'Développement Web',        'text' => 'Sites et applications web sur mesure, rapides et robustes, pensés pour vos utilisateurs.', 'tags' => ['Laravel', 'PHP', 'JS']],
        ['title' => 'Conception UI / UX',       'text' => 'Des interfaces claires, intuitives et mémorables, prototypées dans Figma avant la première ligne de code.', 'tags' => ['Figma', 'Prototypage']],
        ['title' => 'Bases de données',         'text' => 'Modélisation et intégration de bases fiables pour stocker et exploiter vos données efficacement.', 'tags' => ['MySQL', 'SQL']],
        ['title' => 'Sites WordPress',          'text' => 'Sites vitrines et institutionnels faciles à administrer, personnalisés à votre image.', 'tags' => ['WordPress', 'CMS']],
        ['title' => 'Sécurité & Maintenance',   'text' => 'Mises à jour, corrections, protection contre les failles et suivi de vos applications.', 'tags' => ['Support', 'Sécurité']],
        ['title' => 'Déploiement & Hébergement','text' => 'Mise en ligne de vos projets et accompagnement dans le choix d’un hébergement adapté.', 'tags' => ['DevOps', 'Hosting']],
    ],

    'experiences' => [
        [
            'period'  => 'Juin 2026 — Aujourd’hui',
            'title'   => 'Développeuse Web Fullstack',
            'company' => 'NIYI EXPERTISE',
            'points'  => [
                'Conception, développement et amélioration de plateformes web au sein de l’équipe technique',
                'Développement et intégration de fonctionnalités frontend et backend',
                'Front-end React du site residencejodikca.com, des vues à la consommation des API',
                'Front-end de la plateforme de réservation kailyo.com',
                'Tests fonctionnels et vérification des fonctionnalités développées',
                'Échanges avec les clients pour recueillir leurs besoins et proposer des solutions adaptées',
            ],
            'current' => true,
        ],
        [
            'period'  => 'Oct. 2024 — Aujourd’hui',
            'title'   => 'Appui à la communication',
            'company' => 'Fondation des Jeunes Amazones pour le Développement (FJAD)',
            'points'  => ['Aide à la création de contenus visuels et éditoriaux'],
            'current' => true,
        ],
        [
            'period'  => 'Mars 2024 — Déc. 2025',
            'title'   => 'Développeuse Frontend',
            'company' => 'UDI-INNOVATE',
            'points'  => ['Participation à la conception de la plateforme Orienty.bj', 'Lauréate du Hackathon Celtiis en équipe'],
        ],
        [
            'period'  => 'Mars — Août 2024',
            'title'   => 'Stage — Développement Web',
            'company' => 'Waxangari Labs',
            'points'  => ['Conception du site wsa.waxangarilabs.org (WordPress)', 'Collaboration sur plusieurs projets web'],
        ],
    ],

    'education' => [
        [
            'period' => '2022 — 2025',
            'title'  => 'Licence pro. Systèmes Informatiques et Logiciels',
            'school' => 'HECM Parakou',
            'note'   => 'Mention Très bien',
        ],
        [
            'period' => '2020 — 2022',
            'title'  => 'Diplôme technique — Développement Web & Mobile',
            'school' => 'Lycée Technique et Professionnel de Tchaourou',
            'note'   => 'Mention Assez bien',
        ],
        [
            'period' => '2023 — 2024',
            'title'  => 'Certifications : SQL · Mini-développeur d’application (Celtiis)',
            'school' => 'Certifications professionnelles',
            'note'   => null,
        ],
    ],

    /*
    |----------------------------------------------------------------------
    | DISTINCTIONS — hackathons, prix, concours (section à part des projets)
    |----------------------------------------------------------------------
    | 'photos' : 1 ou 2 images dans public/assets/img/awards/ , avec une légende.
    */
    'awards' => [
        [
            'title'       => 'Lauréate du Hackathon Celtiis',
            'event'       => 'Hackathon Celtiis',
            'organizer'   => 'Celtiis Bénin',
            'year'        => '2024',
            'rank'        => 'Équipe lauréate',
            'description' => 'Avec mon équipe, nous avons imaginé et prototypé une solution numérique en un temps limité, puis l’avons présentée au jury. Notre projet a été désigné lauréat du hackathon.',
            'tags'        => ['Travail en équipe', 'Prototypage rapide', 'Pitch devant jury'],
            'photos'      => [
                ['src' => 'assets/img/awards/hackathon-celtiis-ceremonie.webp', 'caption' => 'Remise des prix'],
                ['src' => 'assets/img/awards/hackathon-celtiis-equipe.webp', 'caption' => 'L’équipe lauréate'],
            ],
        ],
    ],

    /*
    |----------------------------------------------------------------------
    | PROJETS — modèle d'un projet (tous les champs sauf 'title' sont optionnels)
    |----------------------------------------------------------------------
    |  'title'       => 'Nom du projet',
    |  'category'    => 'Web',              // sert aux filtres (Web, WordPress, Design, ...)
    |  'year'        => '2025',
    |  'role'        => 'Ton rôle',
    |  'client'      => 'Client / contexte',
    |  'summary'     => 'Une phrase d’accroche (affichée sur la carte)',
    |  'description' => 'Texte détaillé (affiché dans la fiche projet)',
    |  'highlights'  => ['Point fort 1', 'Point fort 2'],
    |  'stack'       => ['Laravel', 'MySQL'],
    |  'image'       => 'assets/img/projects/mon-projet.jpg',   // ou null
    |  'gallery'     => ['assets/img/projects/mon-projet-2.jpg'],
    |  'url'         => 'https://...',      // lien du site en ligne, ou null
    |  'github'      => 'https://github.com/...', // ou null
    |  'color'       => '#2f6bff',          // couleur d’accent du projet
    */
    'projects' => [
        [
            'title'       => 'Résidence Jodikca',
            'category'    => 'Web',
            'year'        => '2026',
            'role'        => 'Développeuse Front-end',
            'client'      => 'Résidence Jodikca — projet NIYI EXPERTISE',
            'summary'     => 'Site de réservation en ligne d’une résidence hôtelière à Cotonou, avec paiement Mobile Money.',
            'description' => 'Au sein de NIYI EXPERTISE, j’ai développé le front-end du site de la Résidence Jodikca, résidence hôtelière et location meublée à Cotonou (Cadjehoun) : de l’intégration des vues jusqu’à la consommation des API en React. Le site présente les chambres et la résidence entière, et permet la réservation en ligne avec paiement Mobile Money.',
            'highlights'  => ['Intégration des vues en React', 'Consommation des API (réservation, chambres)', 'Travail en équipe au sein de NIYI EXPERTISE'],
            'stack'       => ['React', 'API REST', 'JavaScript', 'CSS'],
            'image'       => 'assets/img/projects/residence-jodikca.webp',
            'gallery'     => [],
            'url'         => 'https://residencejodikca.com',
            'github'      => null,
            'color'       => '#d4a373',
        ],
        [
            'title'       => 'Kaïlyo',
            'category'    => 'Web',
            'year'        => '2026',
            'role'        => 'Développeuse Front-end',
            'client'      => 'Kaïlyo — projet NIYI EXPERTISE',
            'summary'     => 'Plateforme de réservation de logements meublés vérifiés à Cotonou et en Afrique de l’Ouest.',
            'description' => 'Au sein de NIYI EXPERTISE, j’ai travaillé sur le front-end de Kaïlyo, une plateforme de réservation de logements meublés vérifiés (appartements, villas, studios) à Cotonou et ailleurs en Afrique de l’Ouest : recherche par destination et par dates, fiches logements, tarifs à l’heure ou à la journée.',
            'highlights'  => ['Intégration des interfaces de recherche et des fiches logements', 'Consommation des API', 'Travail en équipe au sein de NIYI EXPERTISE'],
            'stack'       => ['React', 'API REST', 'JavaScript', 'CSS'],
            'image'       => 'assets/img/projects/kailyo.webp',
            'gallery'     => [],
            'url'         => 'https://kailyo.com/acceuil',
            'github'      => null,
            'color'       => '#e8552d',
        ],
        [
            'title'       => 'WSA — Waxangari Labs',
            'category'    => 'WordPress',
            'year'        => '2024',
            'role'        => 'Conception & développement',
            'client'      => 'Waxangari Labs',
            'summary'     => 'Le site de la Waxangari Startup Academy, programme d’accompagnement de 6 mois pour porteurs de projets innovants.',
            'description' => 'Conception complète du site de la Waxangari Startup Academy (WSA) sous WordPress pendant mon stage chez Waxangari Labs : structure des contenus, pages du programme, appel à candidatures, FAQ et actualités, personnalisation du thème et mise en ligne.',
            'highlights'  => ['Personnalisation du thème', 'Site administrable par le client'],
            'stack'       => ['WordPress', 'Elementor', 'CSS'],
            'image'       => 'assets/img/projects/wsa-waxangari.webp',
            'gallery'     => [],
            'url'         => 'https://wsa.waxangarilabs.org',
            'github'      => null,
            'color'       => '#ff7a3d',
        ],
        [
            'title'       => 'Portfolio 3D',
            'category'    => 'Web',
            'year'        => '2026',
            'role'        => 'Design & développement',
            'client'      => 'Projet personnel',
            'summary'     => 'Ce site : un univers de particules WebGL qui se transforme au fil du scroll.',
            'description' => 'Portfolio conçu et développé from scratch : scène Three.js avec 15 000 particules animées par shaders GLSL, transitions GSAP ScrollTrigger, défilement fluide et contenu entièrement piloté par Laravel.',
            'highlights'  => ['Shaders GLSL personnalisés', 'Morphing de particules au scroll', 'Contenu géré dans Laravel'],
            'stack'       => ['Laravel', 'Three.js', 'GSAP', 'GLSL'],
            'image'       => 'assets/img/projects/portfolio-3d.webp',
            'gallery'     => [],
            'url'         => null,
            'github'      => 'https://github.com/10wassi',
            'color'       => '#22d3ee',
        ],
        [
            'title'       => 'Communication FJAD',
            'category'    => 'Design',
            'year'        => '2025',
            'role'        => 'Appui à la communication',
            'client'      => 'Fondation des Jeunes Amazones pour le Développement',
            'summary'     => 'Aide à la création de contenus visuels pour les campagnes et réseaux sociaux de la fondation.',
            'description' => 'Aide à la conception de visuels et de contenus pour la communication de la FJAD. (Ajoute quelques visuels dans la galerie !)',
            'highlights'  => ['Identité visuelle cohérente', 'Contenus réseaux sociaux'],
            'stack'       => ['Figma', 'Canva'],
            'image'       => null,
            'gallery'     => [],
            'url'         => null,
            'github'      => null,
            'color'       => '#f43f5e',
        ],
    ],

];
