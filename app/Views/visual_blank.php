<?php
/**
 * Vue "Visualisation" vide (avant analyse).
 *
 * @file visual_blank.php
 * @brief Affiche l’état initial de la section 2 lorsque
 *        aucune émotion n’a encore été analysée.
 *
 * @details
 * - Cette vue sert de placeholder pédagogique : elle annonce la présence
 *   d’une jauge d’activation polyvagale qui apparaîtra après soumission
 *   du formulaire de sélection (étape 1).
 * - Elle est remplacée par la vue `visual_result.php` lorsque
 *   l’application dispose d’un résultat d’inférence.
 *
 * @see visual_result.php
 */
?>

<div class="card">
    <h2>2) Visualisation</h2>
    <p class="muted">Sélectionne une émotion pour voir la jauge d’activation.</p>
</div>