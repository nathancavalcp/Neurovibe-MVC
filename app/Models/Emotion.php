<?php
declare(strict_types=1);

namespace App\Models;

/**
 * Classe représentant une émotion ou un comportement dans le modèle.
 *
 * @file Emotion.php
 * @brief Entité simple (Data Object) qui stocke les informations d’une émotion.
 *
 * @details
 * - Chaque émotion est définie par :
 *   - un identifiant unique (`$id`) utilisé dans les formulaires ou comme clé
 *   - un libellé lisible (`$label`) affiché dans les menus
 *   - des pondérations (`$weights`) indiquant l’intensité relative
 *     des trois voies du système nerveux (ventral, sympathique, dorsal)
 *
 * Exemple de création :
 * @code
 * $e = new Emotion(
 *   'colere',
 *   'Colère',
 *   ['ventral'=>0.0, 'sympathique'=>0.9, 'dorsal'=>0.1]
 * );
 * @endcode
 */
final class Emotion
{
  /**
   * @param string $id Identifiant unique de l’émotion (clé technique)
   * @param string $label Libellé affiché à l’utilisateur
   * @param array{ventral:float,sympathique:float,dorsal:float} $weights
   *        Pondérations de l’émotion pour chaque voie polyvagale
   */
  public function __construct(
    public string $id,
    public string $label,
    public array $weights
  ) {
  }
}
