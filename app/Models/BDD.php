<?php
declare(strict_types=1);

namespace App\Models;

use SQLite3;
use SQLite3Result;

/**
 * @file BDD.php
 * @brief Accès SQLite minimal pour le projet (4 requêtes essentielles).
 *
 * @details
 * Méthodes fournies :
 *  - emotionsMenu()      : liste pour la <select> (id,label)
 *  - emotion($id)        : charge une Emotion (avec 3 poids)
 *  - markersFor($state)  : indices corporels d’un état
 *  - suggestionsFor($s)  : actions proposées d’un état
 *
 * @see Emotion
 */
final class BDD
{
  /** @var string Chemin vers le fichier SQLite. À adapter si besoin. */
  private static string $cheminDeLaBDD = __DIR__ . '/../../var/neurovibe.db';

  /** @var ?SQLite3 Connexion réutilisée. */
  private static ?SQLite3 $conn = null;

  /**
   * @brief (Optionnel) Change le chemin de la base (ex. pour tests).
   * @param string $chemin Chemin vers le fichier .db
   * @return void
   */
  public static function setChemin(string $chemin): void
  {
    self::$cheminDeLaBDD = $chemin;
    if (self::$conn instanceof SQLite3) {
      self::$conn->close();
      self::$conn = null;
    }
  }

  /**
   * @brief Retourne une connexion prête (PRAGMA FK activé).
   * @return SQLite3
   */
  private static function db(): SQLite3
  {
    if (self::$conn instanceof SQLite3) {
      return self::$conn;
    }
    $db = new SQLite3(self::$cheminDeLaBDD);
    $db->busyTimeout(3000);
    $db->exec('PRAGMA foreign_keys = ON;');
    self::$conn = $db;
    return $db;
  }

  /**
   * @brief Liste des émotions pour alimenter la <select> (objets Emotion).
   * @return Emotion[] Tableau d'objets Emotion (id, label, weights=0.0)
   * @details Ne charge pas les poids en BDD pour rester léger. Les poids sont
   *          initialisés à 0.0 (placeholders). Pour l’analyse, appeler emotion($id).
   * @warning Ne pas utiliser ces objets pour InferenceService::infer().
   */
  public static function emotionsMenu(): array
  {
    $db = self::db();
    $req = 'SELECT id, label FROM emotions ORDER BY label';
    $res = $db->query($req);

    $out = [];
    if ($res instanceof SQLite3Result) {
      while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
        $out[] = new Emotion(
          (string) $row['id'],
          (string) $row['label'],
          ['ventral' => 0.0, 'sympathique' => 0.0, 'dorsal' => 0.0] // placeholders
        );
      }
    }
    return $out;
  }


  /**
   * @brief Charger une émotion sous forme d'objet Emotion.
   * @param string $id Identifiant (ex. 'colere')
   * @param bool $withWeights true = charge aussi les 3 poids ; false = id+label uniquement (poids placeholders = 0.0)
   * @return Emotion|null
   *
   * @note Quand $withWeights=false, l'objet Emotion contient des poids
   *       ['ventral'=>0.0,'sympathique'=>0.0,'dorsal'=>0.0]. Ne pas utiliser pour l'inférence.
   */
  public static function emotion(string $id, bool $withWeights = true): ?Emotion
  {
    $db = self::db();

    if ($withWeights) {
      // Retour complet (avec jointure + poids)
      $req = 'SELECT e.id, e.label, w.state_code, w.weight ';
      $req .= 'FROM emotions e ';
      $req .= 'JOIN emotion_weights w ON w.emotion_id = e.id ';
      $req .= 'WHERE e.id = :id';

      $stmt = $db->prepare($req);
      if (!$stmt)
        return null;
      $stmt->bindValue(':id', $id, SQLITE3_TEXT);

      $res = $stmt->execute();
      if (!$res instanceof SQLite3Result)
        return null;

      $label = null;
      $weights = ['ventral' => 0.0, 'sympathique' => 0.0, 'dorsal' => 0.0];

      while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
        $label = (string) $row['label'];
        $state = (string) $row['state_code'];
        $weights[$state] = (float) $row['weight'];
      }
      return $label === null ? null : new Emotion($id, $label, $weights);
    }

    // Mode "léger" : pas de jointure, juste id+label ; on met des poids placeholders
    $stmt = $db->prepare('SELECT id, label FROM emotions WHERE id = :id');
    if (!$stmt)
      return null;
    $stmt->bindValue(':id', $id, SQLITE3_TEXT);

    $res = $stmt->execute();
    $row = $res ? $res->fetchArray(SQLITE3_ASSOC) : false;

    if (!$row)
      return null;

    $placeholder = ['ventral' => 0.0, 'sympathique' => 0.0, 'dorsal' => 0.0];
    return new Emotion((string) $row['id'], (string) $row['label'], $placeholder);
  }

  /**
   * @brief Indices corporels pour un état donné.
   * @param string $state 'ventral'|'sympathique'|'dorsal'
   * @return string[]
   */
  public static function markersFor(string $state): array
  {
    $db = self::db();

    $req = 'SELECT m.text ';
    $req .= 'FROM markers m ';
    $req .= 'JOIN states s ON s.code = m.state_code ';
    $req .= 'WHERE m.state_code = :st ';
    $req .= 'ORDER BY m.sort_order, m.id';

    $stmt = $db->prepare($req);
    if (!$stmt)
      return [];
    $stmt->bindValue(':st', $state, SQLITE3_TEXT);

    $res = $stmt->execute();
    if (!$res instanceof SQLite3Result)
      return [];

    $out = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
      $out[] = (string) $row['text'];
    }
    return $out;
  }

  /**
   * @brief Actions proposées pour un état donné.
   * @param string $state 'ventral'|'sympathique'|'dorsal'
   * @return string[]
   */
  public static function suggestionsFor(string $state): array
  {
    $db = self::db();

    $req = 'SELECT s2.text ';
    $req .= 'FROM suggestions s2 ';
    $req .= 'JOIN states st ON st.code = s2.state_code ';
    $req .= 'WHERE s2.state_code = :st ';
    $req .= 'ORDER BY s2.sort_order, s2.id';

    $stmt = $db->prepare($req);
    if (!$stmt)
      return [];
    $stmt->bindValue(':st', $state, SQLITE3_TEXT);

    $res = $stmt->execute();
    if (!$res instanceof SQLite3Result)
      return [];

    $out = [];
    while ($row = $res->fetchArray(SQLITE3_ASSOC)) {
      $out[] = (string) $row['text'];
    }
    return $out;
  }
}
