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
        'location'   => 'Parakou, Bénin',
        'timezone'   => 'Africa/Porto-Novo',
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
            'period'  => '2024 — Aujourd’hui',
            'title'   => 'Développeuse Frontend',
            'company' => 'UDI-INNOVATE',
            'points'  => ['Participation à la conception de la plateforme Orienty.bj', 'Lauréate du Hackathon Celtiis en équipe'],
            'current' => true,
        ],
        [
            'period'  => 'Depuis oct. 2024',
            'title'   => 'Chargée de communication',
            'company' => 'Fondation des Jeunes Amazones pour le Développement (FJAD)',
            'points'  => ['Création de contenus visuels et éditoriaux'],
        ],
        [
            'period'  => 'Mars — Août 2024',
            'title'   => 'Stage — Développement Web',
            'company' => 'Waxangari Labs',
            'points'  => ['Conception du site WSA.waxangarilabs.com (WordPress)', 'Collaboration sur plusieurs projets web'],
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
            'title'       => 'Orienty.bj',
            'category'    => 'Web',
            'year'        => '2024',
            'role'        => 'Développeuse Frontend',
            'client'      => 'UDI-INNOVATE',
            'summary'     => 'Plateforme d’orientation scolaire et professionnelle pour les jeunes au Bénin.',
            'description' => 'Participation à la conception et au développement de l’interface de la plateforme Orienty.bj au sein de l’équipe UDI-INNOVATE. (Décris ici le problème résolu, ta contribution et le résultat.)',
            'highlights'  => ['Intégration d’interfaces responsives', 'Travail en équipe produit'],
            'stack'       => ['HTML', 'CSS', 'JavaScript'],
            'image'       => null,
            'gallery'     => [],
            'url'         => 'https://orienty.bj',
            'github'      => null,
            'color'       => '#2f6bff',
        ],
        [
            'title'       => 'WSA — Waxangari Labs',
            'category'    => 'WordPress',
            'year'        => '2024',
            'role'        => 'Conception & développement',
            'client'      => 'Waxangari Labs',
            'summary'     => 'Site WordPress réalisé de A à Z pendant mon stage chez Waxangari Labs.',
            'description' => 'Conception complète du site WSA.waxangarilabs.com sous WordPress : structure des contenus, personnalisation du thème et mise en ligne.',
            'highlights'  => ['Personnalisation du thème', 'Site administrable par le client'],
            'stack'       => ['WordPress', 'CSS', 'PHP'],
            'image'       => null,
            'gallery'     => [],
            'url'         => 'https://wsa.waxangarilabs.com',
            'github'      => null,
            'color'       => '#ff7a3d',
        ],
        [
            'title'       => 'Hackathon Celtiis',
            'category'    => 'Web',
            'year'        => '2024',
            'role'        => 'Développeuse — équipe lauréate',
            'client'      => 'Celtiis Bénin',
            'summary'     => 'Solution numérique imaginée et prototypée en équipe — projet lauréat du hackathon.',
            'description' => 'Projet développé en équipe dans le cadre du Hackathon Celtiis, récompensé par la victoire. (Décris l’idée, ton rôle et la stack utilisée.)',
            'highlights'  => ['Lauréate du hackathon', 'Prototype livré en temps limité'],
            'stack'       => ['Laravel', 'MySQL'],
            'image'       => null,
            'gallery'     => [],
            'url'         => null,
            'github'      => null,
            'color'       => '#a855f7',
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
            'image'       => null,
            'gallery'     => [],
            'url'         => null,
            'github'      => 'https://github.com/10wassi',
            'color'       => '#22d3ee',
        ],
        [
            'title'       => 'Communication FJAD',
            'category'    => 'Design',
            'year'        => '2025',
            'role'        => 'Chargée de communication',
            'client'      => 'Fondation des Jeunes Amazones pour le Développement',
            'summary'     => 'Création de contenus visuels pour les campagnes et réseaux sociaux de la fondation.',
            'description' => 'Conception de visuels et de contenus pour la communication de la FJAD. (Ajoute quelques visuels dans la galerie !)',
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
