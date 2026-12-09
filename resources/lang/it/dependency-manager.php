<?php

// translations for Daljo25/FilamentDependencyManager
return [
    'navigation' => [
        'title' => 'Gestione dipendenze',
        'label' => 'Gestione dipendenze',
        'group' => 'Gestione dipendenze',
    ],

    'composer' => [
        'title' => 'Dipendenze Composer',
        'navigation_label' => 'Composer',
    ],

    'npm' => [
        'title' => 'Dipendenze NPM',
        'navigation_label' => 'NPM',
        'columns' => [
            'type' => 'Tipo',
        ],
        'actions' => [
            'view_npm' => 'Vedi su NPM',
        ],
        'empty' => [
            'heading' => 'Tutto aggiornato 🎉',
            'description' => 'Nessun aggiornamento NPM disponibile.',
        ],
    ],

    'table' => [
        'columns' => [
            'package' => 'Pacchetto',
            'installed' => 'Installata',
            'latest' => 'Ultima versione',
            'update_type' => 'Tipo di aggiornamento',
            'last_updated' => 'Ultimo rilascio',
            'description' => 'Descrizione',
        ],
        'status' => [
            'minor' => 'Minor / Patch',
            'major' => 'Major',
            'up_to_date' => 'Aggiornato',
        ],
        'actions' => [
            'copy_command' => 'Copia comando',
            'copy_success' => 'Comando copiato negli appunti!',
            'changelog' => 'Changelog',
            'refresh' => 'Ricontrolla',
        ],
        'empty' => [
            'heading' => 'Tutto aggiornato 🎉',
            'description' => 'Nessun aggiornamento disponibile.',
        ],
    ],
];
