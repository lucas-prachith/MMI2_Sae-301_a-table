<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion/Créer mon Compte - BattleFood</title>
</head>
<body>

<h1>Battle Food</h1>

<p>Partage, défie, et progresse !</p>



<?php
// var_dump($_SESSION);
if(isset($_SESSION['pseudo'])){
echo "<a class=\"btn-connecter\" href=\"authentification/deconnect.php\">Se déconnecter</a><br>";
echo "<a class=\"btn-connecter\" href=\"accueil.php\">Accéder à ton espace</a>";
} else {
echo "<a class=\"btn-connecter\" href=\"authentification/connect.php\">Se connecter</a><br>";
echo "<a class=\"btn-connecter\" href=\"authentification/inscription.php\">Créer mon compte</a><br>";
echo "<a class=\"btn-connecter\" href=\"authentification/visiteur.php\">Accéder à l'application en tant que visiteur</a>";
}
?>
    
</body>
</html>