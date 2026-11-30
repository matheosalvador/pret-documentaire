<?php

namespace database;

// Adhérents (membres de la bibliothèque)
$adherents = [
    ['id' => 1, 'name' => 'John Doe',      'email' => 'john.doe@example.com',    'password' => 'password123'],
    ['id' => 2, 'name' => 'Marie Curie',   'email' => 'marie.curie@example.com', 'password' => 'password123'],
    ['id' => 3, 'name' => 'Victor Hugo',   'email' => 'victor.hugo@example.com', 'password' => 'password123'],
    ['id' => 4, 'name' => 'Alice Martin',  'email' => 'alice.martin@example.com','password' => 'password123'],
    ['id' => 5, 'name' => 'Paul Verlaine', 'email' => 'paul.v@example.com',      'password' => 'password123'],
];

// Documents disponibles au prêt
$documents = [
    ['id' => 1, 'name' => 'Les Misérables',       'author' => 'Victor Hugo',        'health' => 'good',    'description' => 'Roman classique, édition 1862'],
    ['id' => 2, 'name' => 'L\'Étranger',          'author' => 'Albert Camus',       'health' => 'good',    'description' => 'Roman, collection Folio'],
    ['id' => 3, 'name' => 'Introduction à PHP',   'author' => 'Rasmus Lerdorf',     'health' => 'damaged', 'description' => 'Manuel technique, couverture usée'],
    ['id' => 4, 'name' => 'Le Petit Prince',      'author' => 'Antoine de Saint-Exupéry', 'health' => 'good', 'description' => 'Conte illustré'],
    ['id' => 5, 'name' => 'Germinal',             'author' => 'Émile Zola',         'health' => 'good',    'description' => 'Roman naturaliste'],
    ['id' => 6, 'name' => 'Clean Code',           'author' => 'Robert C. Martin',   'health' => 'good',    'description' => 'Essai sur la qualité logicielle'],
];

// Prêts en cours ou historiques
$prets = [
    [
        'id' => 1,
        'borrower' => 'John Doe',
        'document_title' => 'Les Misérables',
        'loan_date' => '2025-01-10',
        'return_date' => null,
        'health_status' => null,
    ],
    [
        'id' => 2,
        'borrower' => 'Victor Hugo',
        'document_title' => 'Introduction à PHP',
        'loan_date' => '2025-01-12',
        'return_date' => null,
        'health_status' => null,
    ],
    [
        'id' => 3,
        'borrower' => 'Alice Martin',
        'document_title' => 'Le Petit Prince',
        'loan_date' => '2024-12-20',
        'return_date' => '2025-01-05',
        'health_status' => 'good',
    ],
];

// Retours enregistrés
$retours = [
    [
        'id' => 1,
        'loan_id' => 3,
        'borrower' => 'Alice Martin',
        'document_title' => 'Le Petit Prince',
        'return_date' => '2025-01-05',
        'health_status' => 'good',
    ],
];

// Pertes déclarées
$pertes = [
    [
        'id' => 1,
        'loan_id' => 2,
        'loan_concern' => 'Introduction à PHP — Victor Hugo',
        'reason' => 'Document perdu lors du déménagement de l\'adhérent',
        'report_date' => '2025-01-15',
    ],
];

// Compteur pour générer les prochains ID
$nextId = [
    'adherent' => 6,
    'document' => 7,
    'pret' => 4,
    'retour' => 2,
    'perte' => 2,
];

return [
    'adherents' => $adherents,
    'documents' => $documents,
    'prets' => $prets,
    'retours' => $retours,
    'pertes' => $pertes,
    'nextId' => $nextId,
];
