<?php
function lireJson($nomFichier) {
    $chemin = __DIR__ . "/../data/" . $nomFichier;
    if (!file_exists($chemin)) return [];
    $contenu = file_get_contents($chemin);
    return json_decode($contenu, true) ?? [];
}
function sauvegarderPlanning($planning) {
    $chemin = __DIR__ . "/../data/planning_genere.json";
    file_put_contents($chemin, json_encode($planning, JSON_PRETTY_PRINT));
}
?>