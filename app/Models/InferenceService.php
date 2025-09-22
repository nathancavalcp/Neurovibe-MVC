<?php
declare(strict_types=1);

namespace App\Models;

/**
 * @file InferenceService.php
 * @brief Service d'inférence polyvagale : calcule l'état dominant et fournit
 *        des indices corporels/suggestions associées.
 *
 * Inférence : entrée → raisonnement → sortie
 *
 * @details
 * - L'inférence retenue est volontairement simple et pédagogique :
 *   on sélectionne l'état dont la pondération est maximale parmi
 *   {ventral, sympathique, dorsal}.
 * - Les méthodes `markersFor()` et `suggestionsFor()` renvoient des contenus
 *   adaptés à l'état dominant pour guider l'exploration corporelle et les actions.
 *
 * @see Emotion
 */
final class InferenceService
{
  /**
   * @brief Détermine l'état dominant à partir des pondérations d'une émotion.
   *
   * @param Emotion $emotion Emotion dont on veut inférer l'état.
   * @return array{
   *   state: string,
   *   scores: array{ventral:float,sympathique:float,dorsal:float}
   * }
   * - `state` : l'état dominant (ventral|sympathique|dorsal)
   * - `scores`: les pondérations d'entrée, inchangées, pour affichage (0..1)
   *
   * @details
   * **Algorithme** :
   * 1. Récupérer les pondérations tri-états ($emotion->weights).
   * 2. Identifier la valeur maximale via `max($w)`.
   * 3. Récupérer la clé correspondante via `array_keys($w, max($w), true)`.
   * 4. Par sécurité (tableau vide/non conforme), défaut sur 'ventral'.
   *
   * **Complexité** : O(1) car le vecteur est de taille fixe (3).
   */
  public function infer(Emotion $emotion): array
  {
    // 1) Pondérations tri-états (0..1)
    $w = $emotion->weights;

    // 2) Sélectionne l'état dont la pondération est maximale.
    //    `array_keys($w, max($w), true)` retourne la/les clés correspondant à la valeur max.
    //    On prend la première si elle existe, sinon défaut prudent sur 'ventral'.
    $state = array_keys($w, max($w), true)[0] ?? 'ventral';

    // 3) Retourne l'état dominant + les scores (inchangés) pour la visualisation.
    return ['state' => $state, 'scores' => $w];
  }

}
