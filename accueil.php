<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Battle Food</title>
    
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

