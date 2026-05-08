<?php
function salleEstAssezGrande($cap, $eff) {
    return $cap >= $eff;
}

function estCreneauLibre($j, $h, $s_id, $plan) {
    foreach ($plan as $p) {
        if ($p['jour'] == $j && $p['heure'] == $h && $p['id_salle'] == $s_id) return false;
    }
    return true;
}
?>