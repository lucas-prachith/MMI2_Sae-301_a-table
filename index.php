<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion/Créer mon Compte - BattleFood</title>
</head>
<body>

<h1>Battle Food</h1>

<p>Partage, défie, et progresse !</p>



<?php
if(isset($_SESSION['pseudo'])){
echo "<a class=\"btn-connecter\" href=\"authentification/deconnect.php\">Se déconnecter</a>";
} else {
echo "<a class=\"btn-connecter\" href=\"authentification/connect.php\">Se connecter</a><br>";
echo "<a class=\"btn-connecter\" href=\"authentification/inscription.php\">Créer mon compte</a>";
}
?>
    
</body>
</html>