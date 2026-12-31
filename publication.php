<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publication - Battle Food</title>
    <link rel="stylesheet" href="css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

</head>
<body>
    


<?php
require_once __DIR__ . '/includes/init.php';

if (!$connecte) {                          // visiteur : interdit
    header('Location: authentification/connect.php');
    exit;
}
if ($aPublie) {                            // un seul plat par jour
    header('Location: accueil.php');
    exit;
}

$titre = 'Publication';
$retour = 'accueil.php';                     // destination de la flèche
require __DIR__ . '/includes/header.php';
?>
<h1>Publier mon plat du jour</h1>

<!-- un seul form : tout part en une fois -->
<form id="formulaire" action="traite_publication.php" method="POST" enctype="multipart/form-data">

    <section class="etape">
        <h2 tabindex="-1">Photo du jour</h2>
        <video id="video" autoplay playsinline muted hidden></video>
        <canvas id="canvas" hidden></canvas>
        <img id="apercu" alt="Aperçu de ta photo" hidden>
        <p id="message" role="status"></p>
        <button type="button" id="ouvrir">Ouvrir l'appareil photo</button>
        <button type="button" id="prendre" hidden>Prendre la photo</button>
        <button type="button" id="reprendre" hidden>Reprendre</button>
        <label for="photo">Ou choisir une photo</label>
        <input type="file" id="photo" name="photo" accept="image/*" required>
        <button type="button" class="suivant">Valider</button>
    </section>

    <section class="etape" hidden>
        <h2 tabindex="-1">1. Les informations de ton plat</h2>
        <label for="nom_plat">Nom du plat</label>
        <input type="text" id="nom_plat" name="nom_plat" maxlength="50" required>

        <fieldset> <!-- regroupe les choix sous une même question -->
            <legend>Type de plat</legend>
            <label><input type="radio" name="type" value="Entrée" required> Entrée</label>
            <label><input type="radio" name="type" value="Plat"> Plat</label>
            <label><input type="radio" name="type" value="Dessert"> Dessert</label>
        </fieldset>

        <label for="mot_cle">Un mot-clé sur ton plat ?</label>
        <input type="text" id="mot_cle" name="mot_cle" maxlength="50">
        <button type="button" class="suivant">Suivant</button>
    </section>

    <section class="etape" hidden>
        <h2 tabindex="-1">2. Décris ton plat</h2>
        <label for="description">Description</label>
        <textarea id="description" name="description" maxlength="250"></textarea>
        <label for="ingredients">Ingrédients</label>
        <textarea id="ingredients" name="ingredients" maxlength="150" required></textarea>
        <button type="button" class="suivant">Suivant</button>
    </section>

    <section class="etape" hidden>
        <h2 tabindex="-1">3. Valide !</h2>
        <p id="resume"></p>
        <button type="submit">Publier</button>
    </section>
</form>



<script src="js/camera.js"></script>      <!-- celui qu'on a déjà écrit -->
<script src="js/publication.js"></script> <!-- les étapes -->
<?php require __DIR__ . '/includes/footer.php'; ?>

</body>
</html>