<?php
/**
 * Vue "Suggestions" complète (après analyse d’une émotion).
 *
 * @file suggestions.php
 * @brief Affiche les indices corporels et les actions proposées pour réguler l’état dominant détecté.
 *
 * @details
 * - Cette vue est appelée après l’analyse d’une émotion par `AnalysisController`.
 * - Elle reçoit en paramètre :
 *   - $state   : l’état dominant détecté (ventral, sympathique ou dorsal)
 *   - $markers : une liste d’indices corporels caractéristiques de cet état
 *   - $items   : une liste d’actions pratiques proposées pour réguler l’état
 *
 * @var string $state   État dominant actuel
 * @var string[] $markers Liste d’indices corporels (signes dans le corps)
 * @var string[] $items   Liste d’actions proposées (numérotées)
 */
?>

<div class="card">
  <h2>3) Reprendre le contrôle</h2>
  <p class="muted">Repère d’abord l’état dans le corps, puis choisis 1–2 actions.</p>

  <!-- Liste des indices corporels liés à l’état dominant -->
  <h3>Indices corporels</h3>
  <ul>
    <?php foreach ($markers as $m): ?>
      <li><?= htmlspecialchars($m) ?></li>
    <?php endforeach; ?>
  </ul>

  <!-- Liste numérotée des actions proposées -->
  <h3>Actions proposées</h3>
  <div class="grid cols-1">
    <?php foreach ($items as $i => $t): ?>
      <div class="sugg">
        <!-- Pastille numérotée -->
        <div class="idx"><?= $i + 1 ?></div>
        <!-- Texte de l’action -->
        <div><?= htmlspecialchars($t) ?></div>
      </div>
    <?php endforeach; ?>
  </div>
</div>