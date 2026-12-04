<?php
// Exemple corrigé : une API de salles. php -S localhost:8001 salles.php

$chemin = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

header('Content-Type: application/json; charset=utf-8');

$salles = [
    ['id' => 1, 'nom' => 'Atelier réseau', 'places' => 16, 'etage' => 0],
    ['id' => 2, 'nom' => 'Salle de TP', 'places' => 24, 'etage' => 1],
    ['id' => 3, 'nom' => 'Amphi', 'places' => 80, 'etage' => 0],
    ['id' => 4, 'nom' => 'Salle S206', 'places' => 30, 'etage' => 2],
];

function repondre(int $code, array $donnees): void
{
    http_response_code($code);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}

$morceaux = explode('/', $chemin);

if ($morceaux[0] !== 'salles') {
    repondre(404, ['erreur' => 'Route inconnue']);
}

if (count($morceaux) === 1) {
    repondre(200, $salles);
}

foreach ($salles as $salle) {
    if ($salle['id'] === (int) $morceaux[1]) {
        repondre(200, $salle);
    }
}
repondre(404, ['erreur' => 'Salle introuvable']);
