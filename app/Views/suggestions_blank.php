<?php
/**
 * Vue "Suggestions" vide (avant analyse).
 *
 * @file suggestions_blank.php
 * @brief Affiche un encart indiquant qu’aucune suggestion n’est disponible tant qu’aucune émotion n’a été analysée.
 *
 * @details
 * - Cette vue est utilisée lorsque l’utilisateur n’a pas encore choisi d’émotion
 *   ou que l’analyse n’a pas été lancée.
 * - Elle prépare visuellement la 3e étape du processus ("Reprendre le contrôle"),
 *   mais sans encore afficher les listes d’indices corporels ni d’actions proposées.
 */
?>

<div class="card">
    <h2>3) Reprendre le contrôle</h2>
    <p class="muted">Des propositions apparaîtront ici.</p>
</div>