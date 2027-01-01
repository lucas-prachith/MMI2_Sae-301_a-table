<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Inscription - Battle Food</title>
	<link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="css/nav-bar.css">

	<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>

<main class="compte">
    <h1>Créer un compte</h1>


<?php	
if (!isset($_SESSION["pseudo"]))
{ ?>

 <p>Vous avez déjà un compte ? <br> <a href="connect.php">Se connecter</a></p>

 <?php
if (isset($_GET["err"]) && $_GET["err"]=='pseudo'){
	echo ("le pseudo est deja utilisé");
}

if (isset($_GET['err']) == 'email') {
        echo "Cette adresse e-mail est déjà utilisée";
}

?>
	
<form class="carte" action="traite_inscription.php" method="POST">
    <?php if (isset($_GET['err']) && $_GET['err'] === 'pseudo') { ?>
        <p class="erreur" role="alert">Ce pseudo est déjà utilisé</p>
    <?php } ?>

    <?php if (isset($_GET['err']) && $_GET['err'] === 'email') { ?>
        <p class="erreur" role="alert">Cette adresse e-mail est déjà utilisée</p>
    <?php } ?>

    <label for="pseudo">Pseudo</label>
    <input type="text" id="pseudo" name="pseudo" maxlength="50" autocomplete="username" required>

    <label for="email">E-mail</label>
    <input type="email" id="email" name="email" maxlength="60" autocomplete="email" required>

    <label for="mdp">Mot de passe</label>
    <input type="password" id="mdp" name="mdp" autocomplete="new-password" required>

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

