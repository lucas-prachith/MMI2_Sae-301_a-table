<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Inscription - Battle Food</title>
</head>
<body>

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

if (isset($_GET['err']) == 'email') {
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
else { ?> <span> Veuillez vous déconnecter </span>
<?php
echo "<a href=\"deconnect.php\"> Se déconnecter </a>"; }
?>


</body>
</html>

