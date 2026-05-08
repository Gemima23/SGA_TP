<?php
require_once 'gestion_fichiers.php';
require_once 'logique.php';

function genererPlanning() {
    $salles = lireJson('salles.json');
    $promotions = lireJson('promotions.json');
    $cours = lireJson('cours.json');

    // ... à l'intérieur de la fonction genererPlanning() après le chargement des cours ...
$options = lireJson('options.json');

// Fusionner les cours normaux et les options pour le planning
foreach ($options as $opt) {
    $cours[] = [
        "id" => $opt['id'], 
        "nom" => "[Option] " . $opt['nom'], 
        "id_promo" => $opt['id_promo'],
        "effectif_force" => $opt['effectif'] // On utilise l'effectif réduit
    ];
}
    
    $jours = ["Lundi", "Mardi", "Mercredi", "Jeudi", "Vendredi"];
    $creneaux = ["08:00 - 12:00", "13:00 - 17:00"];
    $planning = [];

    foreach ($cours as $c) {
        $promo = null;
        foreach ($promotions as $p) {
            if ($p['id'] == $c['id_promo']) { $promo = $p; break; }
        }
        if (!$promo) continue;

        $attribue = false;
        foreach ($jours as $j) {
            foreach ($creneaux as $h) {
                foreach ($salles as $s) {
                    if (salleEstAssezGrande($s['capacite'], $promo['effectif']) && 
                        estCreneauLibre($j, $h, $s['id'], $planning)) {
                        $planning[] = [
                            "jour" => $j, "heure" => $h, "salle" => $s['nom'],
                            "id_salle" => $s['id'], "cours" => $c['nom'], "promo" => $promo['nom']
                        ];
                        $attribue = true;
                        break 3;
                    }
                }
            }
        }
    }
    return $planning;
}
?>