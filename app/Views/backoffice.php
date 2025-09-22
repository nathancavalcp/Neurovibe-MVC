<?php

?>

<div class="card">
    <h2>Backoffice</h2>
    <p class="muted">Outil permettant une gestion basique des données du jeu.</p>
    <h3>Émotions</h3>
        <form>
            <p>Ajout</p>
            <input type="text" placeholder="Nom de l'émotion">
            <input type="submit" value="Ajouter">
        </form>
        <hr>
        <form>
            <p>Modification</p>
            <?php foreach($emotion as $e):?>
                <div class="card">
                    <label class="muted">Id</label>
                    <input type="text" value="<?=htmlspecialchars($e->id) ?>">
                    <label class="muted"> Nom</label>
                    <input type="text" value="<?=htmlspecialchars($e->label) ?>">
                    <input type="submit" value="Modifier">
                </div>
            <?php endforeach; ?>
        </form>
    <h3>Indicateurs</h3>
        <form>
            <input type="text" placeholder="Nom de l'indicateur">
            <input type="submit" value="Ajouter">
        </form>
    <h3>Suggestions</h3>
        <form>
            <input type="text" placeholder="Nom de la suggestion">
            <input type="submit" value="Ajouter">
        </form>
</div>
