<?php
/**
 * Vue de sélection d’une émotion ou d’un comportement.
 *
 * @file selection.php
 * @brief Affiche un formulaire permettant à l’utilisateur de choisir une émotion,
 *        puis de lancer l’analyse.
 *
 * @details
 * - Cette vue reçoit la liste complète des émotions disponibles (objets Emotion).
 * - Elle génère un `<select>` avec toutes les options.
 * - Si une émotion a déjà été choisie, elle est marquée comme "selected".
 * - Le bouton "Analyser" soumet le formulaire vers `/analyze` (POST).
 *
 * @var \App\Models\Emotion[] $emotions Liste des émotions disponibles
 * @var string|null $selected Identifiant de l’émotion actuellement sélectionnée
 */
$selected = $selected ?? null;
?>

<div class="grid cols-2">
  <!-- Colonne gauche : formulaire de choix -->
  <div class="card">
    <h2>1) Je ressens…</h2>
    <div class="row">
      <label for="emotion">Émotion / Comportement</label>
      <select id="emotion" aria-label="Sélection d'émotion" name="emotion" form="frm">
        <?php foreach ($emotions as $e): ?>
          <option value="<?= htmlspecialchars($e->id) ?>" <?= ($selected === $e->id ? 'selected' : '') ?>>
            <?= htmlspecialchars($e->label) ?>
          </option>
        <?php endforeach; ?>
      </select>
      <button id="btnGo" class="primary" form="frm" type="submit">Analyser</button>
    </div>
    <p class="muted">Astuce : choisis au plus proche, pas besoin d’être parfait.</p>
  </div>

  <!-- Colonne droite : explication -->
  <div class="card">
    <h3>À propos</h3>
    <p>
      Le modèle estime l’activation vagale
      <span class="badge">ventral</span>,
      <span class="badge">sympathique</span>,
      ou <span class="badge">dorsal</span>
      à partir de pondérations pédagogiques.
    </p>
  </div>
</div>

<!-- Formulaire qui sera soumis à /analyze -->
<form id="frm" method="post" action="/analyze"></form>