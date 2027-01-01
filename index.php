<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion/Créer mon Compte - BattleFood</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/nav-bar.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<body class="page-bienvenue">

<main class="bienvenue">

    <h1><img src="images/logo.png" alt="Battle Food"></h1>
    <p>Partage, défie, et progresse !</p>



<?php
// var_dump($_SESSION);
 if(isset($_SESSION['pseudo'])){   // déjà connecté
        echo "<a class=\"btn-connecter\" href=\"accueil.php\">Accéder à ton espace</a>";
        echo "<a class=\"btn-connecter btn-secondaire\" href=\"authentification/deconnect.php\">Se déconnecter</a>";
    } else {                          // visiteur
        echo "<a class=\"btn-connecter\" href=\"authentification/connect.php\">Se connecter</a>";
        echo "<a class=\"btn-connecter btn-secondaire\" href=\"authentification/inscription.php\">Créer mon compte</a>";
        echo "<a class=\"lien-visiteur\" href=\"accueil.php\">Continuer en tant que visiteur</a>";
    }
    ?>
    
</body>
</html>