<?php
/**
 * Vue principale qui assemble toutes les sections de la page.
 *
 * @file page.php
 * @brief Cette vue est le "layout" global de l’application.
 *
 * @details
 * - Elle reçoit trois fragments HTML pré-générés par d’autres vues :
 *   - $sectionSelection : formulaire de sélection d’une émotion
 *   - $sectionVisual    : visualisation (jauge SVG)
 *   - $sectionSuggest   : suggestions d’actions
 * - Elle se contente de les insérer dans la structure HTML commune
 *   (header, main, footer).
 *
 * @var string $sectionSelection Code HTML de la section de sélection d’émotion
 * @var string $sectionVisual    Code HTML de la section de visualisation
 * @var string $sectionSuggest   Code HTML de la section de suggestions
 */
?>

<!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8" />
  <title>Jeu Polyvagal – MVC (local v2)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- Icône en SVG encodé en data URI -->
  <link rel="icon"
    href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect x='8' y='8' width='48' height='48' rx='10' fill='%23223045'/%3E%3Crect x='16' y='18' width='32' height='6' rx='3' fill='%236b7280'/%3E%3Crect x='16' y='29' width='32' height='6' rx='3' fill='%236b7280'/%3E%3Crect x='16' y='40' width='16' height='6' rx='3' fill='%236b7280'/%3E%3C/svg%3E">
  <link rel="stylesheet" href="/styles.css" />
</head>

<body>
  <header>
    <h1>Jeu Polyvagal</h1>
    <p>Exprime ce que tu ressens, observe ce qui s'active, puis choisis une action pour te réguler.</p>
  </header>

  <main id="app">
    <!-- Insertion des trois sous-vues -->
    <section id="selection"><?= $sectionSelection ?></section>
    <section id="visualisation"><?= $sectionVisual ?></section>
    <section id="suggestions"><?= $sectionSuggest ?></section>
    <section id="backoffice"><?= $sectionBackoffice ?></section>
  </main>

  <footer>
    <small>© <?= date('Y') ?> – Démo pédagogique MVC/POO - BTS SIO</small>
    <a href="backoffice">Backoffice</a>
  </footer>
</body>

</html>