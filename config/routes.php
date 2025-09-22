<?php
/**
 * Définition des routes de l’application.
 *
 * @file routes.php
 * @brief Ce fichier associe les URL de l’application aux contrôleurs/méthodes qui doivent les traiter.
 *
 * @details
 * - C’est ici qu’on décide quel contrôleur sera appelé en fonction de l’URL demandée par l’utilisateur.
 * - Une route correspond à une combinaison (méthode HTTP + chemin).
 *   - Exemple : `GET /` → HomeController::index
 *   - Exemple : `POST /analyze` → AnalysisController::analyze
 * - Les contrôleurs reçoivent en paramètre la requête (`Request`) et la réponse (`Response`).
 *
 * @see App\\Controllers\\HomeController
 * @see App\\Controllers\\AnalysisController
 * @see App\\Models\\InferenceService
 */

declare(strict_types=1);

use App\Core\{Router, Request, Response};
use App\Controllers\{HomeController, AnalysisController, BackofficeController, DataController};
use App\Models\{InferenceService, BDD};

/**
 * Fonction de configuration des routes.
 *
 * @param Router $router Routeur sur lequel on enregistre les routes.
 * @return callable Callback vide (ici non utilisé, mais permet de chaîner si besoin).
 */
return function (Router $router): callable {
  // Initialisation des dépendances (modèle + service d'inférence)
  $inf = new InferenceService();

  // Création des contrôleurs avec leurs dépendances
  $home = new HomeController($inf);
  $ana = new AnalysisController($inf);
  $bac = new BackofficeController($inf);
  $data = new DataController($inf);

  // Route GET "/" → page d’accueil avec sélection des émotions
  $router->get('/', fn(Request $q, Response $s) => $home->index($q, $s));

  // Route POST "/analyze" → analyse de l’émotion choisie
  $router->post('/analyze', fn(Request $q, Response $s) => $ana->analyze($q, $s));

  $router->post('/add', fn(Request $q, Response $s) => $data->addData());
  $router->post('/edit', fn(Request $q, Response $s) => $data->editData());
  $router->post('/delete', fn(Request $q, Response $s) => $data->deleteData());


  $router->get('/backoffice', fn(Request $q, Response $s) => $bac->afficherBackoffice($q, $s));

  // Retourne un callback neutre (non utilisé ici)
  return fn() => null;
};
