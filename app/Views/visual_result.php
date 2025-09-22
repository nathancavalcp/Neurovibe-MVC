<?php
/**
 * Vue "Visualisation" — jauge SVG après inférence (version identique au JS).
 *
 * @file visual_result.php
 * @brief Affiche la jauge à trois barres (ventral, sympathique, dorsal)
 *        avec styles inline pour correspondre au rendu de VisualisationView.js.
 *
 * @details
 * Données attendues :
 * - $result : [
 *      'state'  => 'ventral'|'sympathique'|'dorsal',  // état dominant
 *      'scores' => ['ventral'=>float, 'sympathique'=>float, 'dorsal'=>float] // 0..1
 *   ]
 * - $emotion : \App\Models\Emotion (non utilisée ici mais laissée pour extension)
 *
 * Logique :
 * - Chaque score est converti en % (arrondi).
 * - Hauteur des barres = % * 2 px (min 6px pour visibilité).
 * - La barre de l’état dominant est mise en avant (opacity=1, stroke blanc).
 * - Les autres barres sont atténuées (opacity=0.65).
 *
 * Différences par rapport à la première version :
 * - Coordonnées (x, viewBox, axes) strictement alignées sur le JS.
 * - Styles inline (fill, stroke, font-size, couleurs).
 * - Ajout du bloc <div class="kpis"> avec badges.
 *
 * Accessibilité :
 * - role="img" + aria-label sur le <svg>.
 * - Pourcentages et labels affichés en <text>.
 */

 /** @var array $result */
 /** @var \App\Models\Emotion $emotion */

$state  = $result['state'];
$scores = $result['scores'];

/**
 * @brief Convertit un score (0..1) en pourcentage entier.
 * @param string $k Clé ('ventral'|'sympathique'|'dorsal')
 * @return int Pourcentage arrondi
 */
$pct = fn($k) => (int) round(($scores[$k] ?? 0) * 100);

/**
 * @brief Calcule la hauteur en pixels pour une barre.
 * @param string $k Clé d’état
 * @return int Hauteur (2 px par %), min = 6
 */
$h = fn($k) => max(6, $pct($k) * 2);

/**
 * @brief Détermine l’opacité selon si l’état est dominant ou non.
 * @param string $k Clé d’état
 * @return float 1.0 si dominant, 0.65 sinon
 */
$activeFor = fn($k) => ($state === $k ? 1 : 0.65);

/**
 * @brief Définition des barres (positions X, libellé, couleur).
 * @var array<int,array{key:string,x:int,label:string,color:string}>
 */
$bars = [
  [ 'key' => 'ventral',     'x' =>  60, 'label' => 'Ventral',     'color' => 'var(--ventral)' ],
  [ 'key' => 'sympathique', 'x' => 200, 'label' => 'Sympathique', 'color' => 'var(--sympa)'   ],
  [ 'key' => 'dorsal',      'x' => 340, 'label' => 'Dorsal',      'color' => 'var(--dorsal)'  ],
];
?>
<div class="card">
  <h2>2) Visualisation</h2>

  <!-- Jauge SVG (identique à la version JavaScript) -->
  <svg id="gauge" viewBox="0 0 460 260" role="img" aria-label="Barres d'activation polyvagale">
    <!-- Axes -->
    <line x1="30" y1="220" x2="430" y2="220" stroke="#223045"></line>
    <line x1="30" y1="120" x2="430" y2="120" stroke="#223045" stroke-dasharray="4 4"></line>

    <!-- Labels Y -->
    <text x="20" y="224" font-size="12" fill="#94a3b8">0%</text>
    <text x="20" y="124" font-size="12" fill="#94a3b8">50%</text>
    <text x="20" y="24"  font-size="12" fill="#94a3b8">100%</text>

    <?php foreach ($bars as $b):
      $height = $h($b['key']);
      $y      = 220 - $height;
      $op     = $activeFor($b['key']);
      $stroke = ($op === 1) ? '#ffffffff' : 'none';
    ?>
      <!-- Barre -->
      <rect
        x="<?= $b['x'] - 15 ?>" y="<?= $y ?>" width="100" height="<?= $height ?>"
        rx="10"
        fill="<?= $b['color'] ?>"
        opacity="<?= $op ?>"
        stroke="<?= $stroke ?>" stroke-width="1"
      ></rect>

      <!-- % au-dessus -->
      <text x="<?= $b['x'] + 35 ?>" y="<?= $y - 8 ?>" text-anchor="middle" font-size="14" fill="#cbd5e1">
        <?= $pct($b['key']) ?>%
      </text> 

      <!-- Label -->
      <text x="<?= $b['x'] + 35 ?>" y="245" text-anchor="middle" font-size="14" fill="#cbd5e1">
        <?= $b['label'] ?>
      </text>
    <?php endforeach; ?>
  </svg>

  <span class="badge"><?php echo("État dominant : " . $state)?></span>
  <span class="badge">Lecture pédagogique - non clinique</span>

</div>
