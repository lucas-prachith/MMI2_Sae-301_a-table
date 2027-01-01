<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Battle Food</title>
     <link rel="stylesheet" href="../css/style.css">
     <link rel="stylesheet" href="css/nav-bar.css">

     <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

<main class="compte">
    <h1>Se connecter</h1>
    <p>Vous n'avez pas de compte ?  <br> 
    <a href="inscription.php">Créer un compte</a></p>

    <form class="carte" action="traite_connexion.php" method="POST">
        <?php if (isset($_GET['err'])) { ?>
            <p class="erreur" role="alert">Erreur d'identifiant ou de mot de passe</p>
        <?php } ?>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" autocomplete="email" required>

        <label for="mdp">Mot de passe</label>
        <input type="password" id="mdp" name="mdp" autocomplete="current-password" required>

        <button type="submit">Se connecter</button>
    </form>
</main>
</body>
</html>