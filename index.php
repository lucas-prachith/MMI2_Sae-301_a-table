<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - BattleFood</title>
</head>
<body>

<h1>Battle Food</h1>

<?php
// var_dump($_SESSION);
if (isset($_SESSION['pseudo'])){?>

<div class="bonjour-container"><span class="bonjour">Bonjour <?php echo $_SESSION['pseudo'];?></span></div>

<?php
}
?>

<?php
if(isset($_SESSION['pseudo'])){
echo "<a class=\"btn-connecter\" href=\"authentification/deconnect.php\">Se déconnecter</a>";
} else {
echo "<a class=\"btn-connecter\" href=\"authentification/connect.php\">Se connecter</a><br>";
echo "<a class=\"btn-connecter\" href=\"authentification/inscription.php\">S'inscrire</a>";
}
?>
    
</body>
</html>