<!DOCTYPE html>
<html lang="en">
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


<!-------------------------- COMMENTAIRE -------------------------------->
<!--

message d'erreur à développer :
 
- pour le Pseudo
-pour l'email

-->



<!-- ------------------------------------------------------------ -->

<h1>Inscription</h1>
<?php 
session_start();
?>

<?php	
if (!isset($_SESSION["pseudo"]))
{ 

if (isset($_GET["err"]) && $_GET["err"]=='pseudo'){
	echo ("le pseudo est deja utilisé");
}

if ($_GET['err'] == 'email') {
        echo "Cette adresse e-mail est déjà utilisée";
}

?>
	
<form action="traite_inscription.php" method="POST">

    <div>
        <label for="pseudo">Pseudo :</label>
        <input type="text" id="pseudo" name="pseudo" required>
    </div>

    <div>
        <label for="email">E-mail :</label>
        <input type="text" id="email" name="email" required>
    </div>

    <div>
        <label for="mdp">Mot de passe :</label>
        <input type="password" id="mdp" name="mdp" required>
    </div>

    <button type="submit">Créer mon compte</button>

</form>


<?php
}
else { echo "veuillez vous déconnecter";
echo "<a href=\"deconnect.php\"> se déconnecter </a>"; }
?>


</body>
</html>

