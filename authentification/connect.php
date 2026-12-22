<?php
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Battle Food</title>
</head>
<body>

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
</div>
</body>
</html>