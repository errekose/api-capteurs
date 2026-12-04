<?php
// Mini API JSON : php -S localhost:8000 api.php puis http://localhost:8000

$chemin = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');

// La page web (index.html) est servie telle quelle par le serveur PHP.
if ($chemin === '' || is_file(__DIR__ . '/' . $chemin)) {
    return false;
}

$capteurs = [
    ['id' => 1, 'nom' => 'Température salle S206', 'valeur' => 21.5, 'unite' => '°C', 'actif' => true],
    ['id' => 2, 'nom' => 'Humidité salle S206', 'valeur' => 48, 'unite' => '%', 'actif' => true],
    ['id' => 3, 'nom' => 'CO2 salle S206', 'valeur' => 820, 'unite' => 'ppm', 'actif' => false],
    ['id' => 4, 'nom' => 'Luminosité salle S206', 'valeur' => 350, 'unite' => 'lx', 'actif' => true],
];

// Toutes les réponses de l'API sont du JSON, erreurs comprises.
header('Content-Type: application/json; charset=utf-8');

// Envoie le code, le corps JSON, puis arrête le script.
function repondre(int $code, array $donnees): void
{
    http_response_code($code);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
    exit;
}

// "capteurs/2" devient ['capteurs', '2'].
$morceaux = explode('/', $chemin);

// Une seule ressource connue : capteurs.
if ($morceaux[0] !== 'capteurs' || count($morceaux) > 2) {
    repondre(404, ['erreur' => 'Route inconnue']);
}

// GET /capteurs : la liste complète.
if (count($morceaux) === 1) {
    repondre(200, $capteurs);
}

// GET /capteurs/{id} : un seul capteur.
foreach ($capteurs as $capteur) {
    if ($capteur['id'] === (int) $morceaux[1]) {
        repondre(200, $capteur);
    }
}

repondre(404, ['erreur' => 'Capteur introuvable']);