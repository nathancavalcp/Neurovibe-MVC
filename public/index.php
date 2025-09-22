<?php
/**
 * Point d’entrée principal du projet.
 *
 * @file index.php
 * @brief Ce fichier démarre l’application MVC en PHP :
 *  - charge l’autoloader généré par Composer
 *  - initialise le routeur, la requête et la réponse
 *  - charge la définition des routes
 *  - exécute la route correspondant à l’URL demandée
 *
 * @details
 * **Pourquoi ce fichier est important ?**
 * - C’est la "porte d’entrée" de toutes les requêtes HTTP.
 * - C’est lui qui instancie les objets de base (Router, Request, Response).
 * - Il ne contient pas la logique métier : il délègue aux contrôleurs définis ailleurs.
 *
 * @see App\\Core\\Router
 * @see App\\Core\\Request
 * @see App\\Core\\Response
 */

declare(strict_types=1);

use App\Core\{Router, Request, Response};
use App\Models\BDD;

// Charge automatiquement toutes les classes (PSR-4) via Composer.
// Cela évite de faire des require/include manuels partout.
require __DIR__ . '/../vendor/autoload.php';

// Configure le chemin de la base de données SQLite
BDD::setChemin(dirname(__DIR__) . '/data/neurovibe.db');

// Instancie le routeur (gestionnaire des URL -> contrôleurs)
$router = new Router();

// Construit un objet Request à partir des variables globales PHP ($_GET, $_POST, etc.)
$req = App\Core\Request::fromGlobals();

// Crée une réponse HTTP vide, qui sera remplie par le contrôleur appelé
$res = new Response();

// Charge la configuration des routes (config/routes.php)
// Cette fonction reçoit le routeur et enregistre les routes GET/POST disponibles.
(require __DIR__ . '/../config/routes.php')($router);

// Demande au routeur de traiter la requête et d’envoyer une réponse
$router->dispatch($req, $res);
