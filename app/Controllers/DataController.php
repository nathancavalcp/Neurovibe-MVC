<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Request, Response, View};
use App\Models\{InferenceService, BDD};

/**
 * @file HomeController.php
 * @brief Contrôleur de la page d’accueil (état initial de l’application).
 *
 * @details
 * - Ce contrôleur gère la route GET "/".
 * - Il prépare l’affichage de la page de départ :
 *   - Section 1 (sélection) : menu déroulant avec toutes les émotions.
 *   - Section 2 (visualisation) : jauge vide (placeholder).
 *   - Section 3 (suggestions) : zone vide (placeholder).
 *
 * Le rôle de ce contrôleur est uniquement de préparer la **page initiale**,
 * avant toute interaction de l’utilisateur.
 *
 * @see MappingModel
 * @see InferenceService
 * @see View
 */
final class DataController
{
  /**
   * @brief Constructeur avec injection des dépendances.
   *
   * @param InferenceService $inf Service d’inférence (ici non utilisé directement,
   *                              mais injecté pour homogénéité)
   */
  public function __construct(
    private InferenceService $inf
  ) {
  }

  /**
   * @brief Action principale : affiche la page d’accueil avec sections vides.
   *
   * @param Request $q Requête HTTP entrante (inutile ici mais signature homogène)
   * @param Response $s Réponse HTTP à construire
   *
   * @details
   * Étapes :
   * 1. Récupère la liste des émotions via `MappingModel`.
   * 2. Rend la vue globale `page.php` en lui passant :
   *    - `selection.php` → le menu de sélection des émotions
   *    - `visual_blank.php` → jauge vide
   *    - `suggestions_blank.php` → zone suggestions vide
   * 3. Envoie le HTML généré dans la réponse.
   */
//   public function index(Request $q, Response $s): void
//   {
//     $s->html(View::render('page.php', [
//       'sectionSelection' => View::render('selection.php', [
//         'emotions' => BDD::emotionsMenu()
//       ]),
//       'sectionVisual' => View::render('visual_blank.php'),
//       'sectionSuggest' => View::render('suggestions_blank.php'),
//       'sectionBackoffice' => View::render('backoffice.php', [
//         'emotion' => BDD::emotionsMenu(),
//       ]),
//     ]));
//   }
    public function addData() {

    }

    public function editData() {
        
    }

    public function deleteData() {

    }
}
