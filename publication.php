<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publication - Battle Food</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/nav-bar.css">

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
require __DIR__ . '/includes/nav-bar.php';
?>
<h1 class="titre-publication">Publier mon plat du jour</h1>

<?php
// un message pour chaque code envoyé par traite_publication.php
$messages = [
    'champs'  => 'Vérifie les champs du formulaire.',
    'photo'   => 'Photo refusée : JPEG, PNG ou WebP, 8 Mo maximum.',
    'serveur' => "La publication a échoué, réessaie.",
];
$code = $_GET['err'] ?? '';
if (isset($messages[$code])) { ?>
    <p class="carte erreur" role="alert"><?= $messages[$code] ?></p>
<?php } ?>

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
        <div>
        <label for="photo">Ou choisir une photo</label>
        <input type="file" id="photo" name="photo" accept="image/*" required>
        </div>
        <button type="button" class="suivant">Valider</button>
    </section>

    <section class="etape" hidden>
        <h2 tabindex="-1">1. Les informations de ton plat</h2>
<img class="pastilles" src="images/etape-1.svg" alt="Étape 1 sur 3">
        <div class="label-container">
        <label for="nom_plat">Nom du plat</label>
        <input type="text" id="nom_plat" name="nom_plat" maxlength="50" required >
        </div>
        <div class="label-container">
        <fieldset> <!-- regroupe les choix sous une même question -->
            <legend>Type de plat</legend>
            <label><input type="radio" name="type" value="Entrée" required> Entrée</label>
            <label><input type="radio" name="type" value="Plat"> Plat</label>
            <label><input type="radio" name="type" value="Dessert"> Dessert</label>
        </fieldset>
        </div>
        <div class="label-container">
        <label for="mot_cle">Un mot-clé sur ton plat ?</label>

         <span id="aide-mot-cle">
        Pays, soupe, street food (c'est assez libre)
</span>

        <input type="text" id="mot_cle" name="mot_cle" maxlength="50" aria-describedby="aide-mot-cle">
        </div>
        <button type="button" class="suivant">Suivant</button>
    
    </section>

    <section class="etape" hidden>
        <h2 tabindex="-1">2. Décris ton plat</h2>
<img class="pastilles" src="images/etape-2.svg" alt="Étape 2 sur 3">

        <div class="label-container">
        <label for="description">Description</label>
         <span id="aide-mot-cle">
        Ce qu’il te passe par la tête !
</span>
        
        <textarea id="description" name="description" maxlength="250"></textarea>
        </div>
        <div class="label-container">
        <label for="ingredients">Ingrédients</label>
        <span id="aide-mot-cle">
        Avec une virgule (“,”) de séparation entre chaque ingrédient
</span>
        
        <textarea id="ingredients" name="ingredients" maxlength="150" required></textarea>
        </div>
        <button type="button" class="suivant">Suivant</button>
    </section>

    <section class="etape" hidden>
        <h2 tabindex="-1">3. Valide !</h2>
<img class="pastilles" src="images/etape-3.svg" alt="Étape 3 sur 3">
         <img id="resume-photo" alt="La photo de ton plat">
<dl id="resume">  <!-- liste "intitulé : valeur" -->
    <dt>Nom</dt>         <dd id="r-nom"></dd>
    <dt>Type</dt>        <dd id="r-type"></dd>
    <dt>Mot-clé</dt>     <dd id="r-mot"></dd>
    <dt>Ingrédients</dt> <dd id="r-ingredients"></dd>
    <dt>Description</dt> <dd id="r-description"></dd>
</dl>
        <button type="submit">Publier</button>
    </section>
</form>



<script src="js/camera.js"></script> 
<script src="js/publication.js"></script> <!-- les étapes -->
<?php require __DIR__ . '/includes/footer.php'; ?>

</body>
</html>