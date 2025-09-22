<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Request, Response, View};
use App\Models\{InferenceService, BDD};

/**
 * @file AnalysisController.php
 * @brief Contrôleur chargé de traiter l’analyse d’une émotion.
 *
 * @details
 * - Ce contrôleur gère la route POST "/analyze".
 * - Il :
 *   1. Récupère l’émotion choisie par l’utilisateur dans la requête.
 *   2. Vérifie si l’émotion existe via `MappingModel`.
 *   3. Fait appel à `InferenceService` pour déterminer l’état dominant
 *      et obtenir les indices corporels + suggestions.
 *   4. Reconstruit la page complète (3 sections) avec les vues.
 *
 * @see MappingModel
 * @see InferenceService
 * @see View
 */
final class AnalysisController
{
  /**
   * @brief Constructeur avec injection des dépendances.
   *
   * @param InferenceService $inf Service pour inférer l’état dominant
   */
  public function __construct(
    private InferenceService $inf
  ) {
  }

  /**
   * @brief Action principale : analyse l’émotion sélectionnée et génère la page.
   *
   * @param Request $q Requête HTTP entrante
   * @param Response $s Réponse HTTP à construire
   *
   * @details
   * Étapes :
   * 1. Récupère l’identifiant d’émotion envoyé par le formulaire (`$q->input('emotion')`).
   * 2. Recherche l’émotion correspondante via `$mapping->find()`.
   *    - Si introuvable → retourne une erreur 400.
   * 3. Applique l’inférence :
   *    - `infer()` → état dominant + scores
   *    - `markersFor()` → indices corporels
   *    - `suggestionsFor()` → actions proposées
   * 4. Rend la vue globale `page.php` avec ses 3 sections :
   *    - `selection.php` : liste déroulante des émotions
   *    - `visual_result.php` : jauge SVG avec résultats
   *    - `suggestions.php` : indices corporels + actions
   */
  public function analyze(Request $q, Response $s): void
  {
    // 1. Récupère l’émotion demandée (ex: "colere")
    $id = $q->input('emotion') ?? '';

    // 2. Vérifie que l’émotion existe
    $emotion = BDD::emotion($id);
    if (!$emotion) {
      $s->setStatus(400);
      $s->html('Émotion inconnue');
      return;
    }

    // 3. Effectue l’inférence à partir de l’émotion choisie
    $result = $this->inf->infer($emotion);
    $markers = BDD::markersFor($result['state']);
    $sugg = BDD::suggestionsFor($result['state']);

    // 4. Construit et envoie la page HTML complète
    $s->html(View::render('page.php', [
      'sectionSelection' => View::render('selection.php', [
        'emotions' => BDD::emotionsMenu(),
        'selected' => $id
      ]),
      'sectionVisual' => View::render('visual_result.php', [
        'emotion' => $emotion,
        'result' => $result
      ]),
      'sectionSuggest' => View::render('suggestions.php', [
        'state' => $result['state'],
        'items' => $sugg,
        'markers' => $markers
      ]),
    ]));
  }
}
