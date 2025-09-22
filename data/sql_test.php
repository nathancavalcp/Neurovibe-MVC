<?php
declare(strict_types=1);

/**
 * @file data/sql_test.php
 * @brief Test CLI minimal pour la BDD SQLite (BDD minimaliste : 4 requêtes).
 *
 * Usage :
 *   php data/sql_test.php
 *   php data/sql_test.php colere
 *   php data/sql_test.php colere sympathique
 *
 * Remarques :
 *   - La base SQLite doit s'appeler "neurovibe.db" et se trouver dans le même dossier que ce script.
 */

require_once dirname(__DIR__) . '/app/Models/Emotion.php';
require_once dirname(__DIR__) . '/app/Models/BDD.php';

use App\Models\BDD;
use App\Models\Emotion;

function out(string $line = ''): void { echo $line, PHP_EOL; }

/* --------- Configuration : DB locale dans ce dossier --------- */
$dbPath    = __DIR__ . '/neurovibe.db';
$emotionId = $argv[1] ?? null;                     // ex. 'colere'
$stateArg  = $argv[2] ?? null;                     // 'ventral'|'sympathique'|'dorsal'

if (!is_file($dbPath)) {
  out("ERREUR : base introuvable : $dbPath");
  out("Assure-toi d'avoir créé la base (ex: sqlite3 neurovibe.db < neurovibe_sqlite.sql)");
  exit(1);
}

BDD::setChemin($dbPath);

out('=== SQL Test — BDD/SQLite ===');

/* 1) Menu des émotions (objets Emotion) — aucune duplication */
try {
  /** @var Emotion[] $menu */
  $menu = BDD::emotionsMenu();
  out('');
  out('Menu émotions (id|label) — ' . count($menu) . ' entrées :');
  foreach (array_slice($menu, 0, 10) as $m) {
    out(' - ' . $m->id . ' | ' . $m->label);
  }
  if (!$emotionId) {
    $emotionId = isset($menu[0]) ? $menu[0]->id : null;
    if ($emotionId) out("\nAucune emotion_id fournie : on utilise '" . $emotionId . "'.");
  }
} catch (\Throwable $e) {
  out('ERREUR emotionsMenu(): ' . $e->getMessage());
  exit(1);
}

if (!$emotionId) {
  out("Aucune émotion disponible dans la base. Abandon.");
  exit(1);
}

/* 2) Charger une émotion (id, label, 3 poids) */
try {
  $emo = BDD::emotion($emotionId); // avec poids
  out('');
  if (!$emo instanceof Emotion) {
    out("Emotion '$emotionId' introuvable.");
    exit(1);
  }
  $w = $emo->weights;
  $sum = $w['ventral'] + $w['sympathique'] + $w['dorsal'];

  out("Emotion '$emotionId' : " . $emo->label);
  out(sprintf("  V=%.2f  S=%.2f  D=%.2f  (Σ=%.3f)", $w['ventral'], $w['sympathique'], $w['dorsal'], $sum));

  // État dominant (si non fourni en argument)
  $allowedStates = ['ventral','sympathique','dorsal'];
  if ($stateArg === null || !in_array($stateArg, $allowedStates, true)) {
    $max = max($w['ventral'], $w['sympathique'], $w['dorsal']);
    foreach ($allowedStates as $k) {
      if ($w[$k] === $max) { $stateArg = $k; break; }
    }
    out("État dominant (calculé) : " . $stateArg);
  } else {
    out("État fourni en argument : " . $stateArg);
  }
} catch (\Throwable $e) {
  out('ERREUR emotion(): ' . $e->getMessage());
  exit(1);
}

/* 3) Markers & 4) Suggestions pour l’état choisi */
try {
  $markers = BDD::markersFor($stateArg);
  $suggs   = BDD::suggestionsFor($stateArg);

  out('');
  out("Markers '$stateArg' (" . count($markers) . ') :');
  foreach ($markers as $m) out(' • ' . $m);

  out('');
  out("Suggestions '$stateArg' (" . count($suggs) . ') :');
  foreach ($suggs as $s) out(' • ' . $s);
} catch (\Throwable $e) {
  out('ERREUR markers/suggestions: ' . $e->getMessage());
  exit(1);
}

out('');
out('Fin du test.');
