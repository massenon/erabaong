<?php

return [
    /*
    | Nombre d'e-mails envoyés à chaque passage du planificateur (une fois par minute).
    | Gardez une valeur prudente : la plupart des hébergeurs limitent les envois SMTP (souvent 100 à 500 par heure).
    */
    'batch_size' => (int) env('NEWSLETTER_BATCH_SIZE', 40),
];
