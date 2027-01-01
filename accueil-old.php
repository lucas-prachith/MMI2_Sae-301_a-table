<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Battle Food</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/nav-bar.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Sour+Gummy:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    
</head>

<header>
    <?php require __DIR__ . '/includes/nav-bar.php';?>
</header>
<body>
    <?php
// var_dump($_SESSION);
if (isset($_SESSION['pseudo'])){?>

<div class="bonjour-container"><span class="bonjour">Bonjour <?php echo $_SESSION['pseudo'];?></span></div>

<?php
}
?>

  <main id="contenu"></main>
   <!-- Mettre un aller au contenu pour l'accessibilité -->

</body>
</html>

