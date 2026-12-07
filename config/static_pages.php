<?php

/*
| Pages d'origine du site (mises en page du thème) modifiables depuis Administration > Textes et SEO des pages.
|
| - Le référencement (titre, description, image de partage) est modifiable pour toutes ces pages.
| - Le corps de page ('body' => true) ne l'est que pour les pages éditoriales : le texte saisi dans
|   l'éditeur remplace alors la mise en page d'origine. Les pages qui contiennent un formulaire, la boutique
|   ou une galerie ne peuvent pas être remplacées (le formulaire disparaîtrait).
*/

return [
    'pages' => [
        'home' => ['label' => 'Accueil', 'view' => 'pages.home', 'body' => false],
        'contact' => ['label' => 'Contact', 'view' => 'pages.contact', 'body' => false],
        'faq' => ['label' => 'FAQ', 'view' => 'pages.faq', 'body' => true],
        'actualites' => ['label' => 'Actualités (liste)', 'view' => 'pages.actualites', 'body' => false],
        'boutique' => ['label' => 'Boutique (liste)', 'view' => 'pages.boutique', 'body' => false],

        'a-propos.mission' => ['label' => 'À propos : Notre mission', 'view' => 'pages.a-propos.mission', 'body' => true],
        'a-propos.histoire' => ['label' => 'À propos : Notre histoire', 'view' => 'pages.a-propos.histoire', 'body' => true],
        'a-propos.guide' => ['label' => 'À propos : Le guide Edomahoussi', 'view' => 'pages.a-propos.guide', 'body' => true],
        'a-propos.sanctuaire' => ['label' => 'À propos : Le sanctuaire SOCLOGBO', 'view' => 'pages.a-propos.sanctuaire', 'body' => true],
        'a-propos.temoignages' => ['label' => 'À propos : Témoignages', 'view' => 'pages.a-propos.temoignages', 'body' => true],
        'a-propos.galerie' => ['label' => 'À propos : Galerie', 'view' => 'pages.a-propos.galerie', 'body' => false],

        'enseignements.principes' => ['label' => 'Enseignements : Les principes', 'view' => 'pages.enseignements.principes', 'body' => true],
        'enseignements.guidance' => ['label' => 'Enseignements : Guidance spirituelle', 'view' => 'pages.enseignements.guidance', 'body' => false],
        'enseignements.consultation' => ['label' => 'Enseignements : Consultation personnelle', 'view' => 'pages.enseignements.consultation', 'body' => true],
        'enseignements.bain-de-purification' => ['label' => 'Enseignements : Bain de purification', 'view' => 'pages.enseignements.bain-de-purification', 'body' => true],
        'enseignements.rituels-de-benediction' => ['label' => 'Enseignements : Rituels de bénédiction', 'view' => 'pages.enseignements.rituels-de-benediction', 'body' => true],
        'enseignements.desenvoutement' => ['label' => 'Enseignements : Désenvoûtement', 'view' => 'pages.enseignements.desenvoutement', 'body' => true],
        'enseignements.les-16-principes' => ['label' => 'Enseignements : Les 16 principes de Mahou', 'view' => 'pages.enseignements.les-16-principes', 'body' => true],
        'enseignements.vodoun-parole-vivante' => ['label' => 'Enseignements : Le Vodoun, parole vivante', 'view' => 'pages.enseignements.vodoun-parole-vivante', 'body' => true],
        'enseignements.creer-son-paradis' => ['label' => 'Enseignements : Créer son paradis sur terre', 'view' => 'pages.enseignements.creer-son-paradis', 'body' => true],

        'soutenir.don' => ['label' => 'Soutenir : Faire un don', 'view' => 'pages.soutenir.don', 'body' => false],
        'soutenir.initie' => ['label' => 'Soutenir : Devenir initié', 'view' => 'pages.soutenir.initie', 'body' => false],
        'soutenir.visite' => ['label' => 'Soutenir : Organiser une visite', 'view' => 'pages.soutenir.visite', 'body' => false],

        'legal.mentions' => ['label' => 'Mentions légales', 'view' => 'pages.legal.mentions', 'body' => true],
        'legal.confidentialite' => ['label' => 'Politique de confidentialité', 'view' => 'pages.legal.confidentialite', 'body' => true],
        'legal.plan-site' => ['label' => 'Plan du site', 'view' => 'pages.legal.plan-site', 'body' => false],
    ],
];
