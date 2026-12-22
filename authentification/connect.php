<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>


 <div class="general-centrer">
<h1>Se connecter</h1>
<?php

require "../connexion.php";

if (isset($_GET['err'])){
echo "Erreur de mail ou de mot de passe";}
?>

<form action="traite_connexion.php" method="POST">

    <div>
        <label for="email">E-mail :</label>
        <input type="text" id="email" name="email" required>
    </div>

    <div>
        <label for="mdp">Mot de passe :</label>
        <input type="password" id="mdp" name="mdp" required>
    </div>

    <button type="submit">Se connecter</button>

</form>

<!-- <form action="traitelogin.php">
Login : <br>
<input type="text" name="login">
<br>
Mot de passe : <br> 
<input type="password" name="mdp">
<br>
<button type="submit">Valider</button> -->

</form>
</div>
</body>
</html>