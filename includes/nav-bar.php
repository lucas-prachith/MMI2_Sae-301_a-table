<!-- Il s'agit d'éviter de recopier la nav bar sur toutes les pages -->
<!-- et de les appeler quand on a besoin grâce au PHP avec require_once ("once" qui permet d'éviter de recharger l'information si elle a déjà été chargé) -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Battle Food</title>
     <link rel="stylesheet" href="css/nav-bar.css">
    
</head>


<?php
require_once __DIR__ . '/init.php';
$page = basename($_SERVER['SCRIPT_NAME']); // nom du fichier affiché, ex. "combat.php"
?>

<nav class="menu" aria-label="Navigation principale">
    <ul>
        <li>
            <a href="index.php" <?php if ($page == 'index.php') { echo 'aria-current="page"'; } ?>>
                <img src="images/icons/accueil.svg" alt="Accueil"></a>
        </li>
        <li>
            <a href="notation.php" <?php if ($page == 'notation.php') { echo 'aria-current="page"'; } ?>>
                <img src="images/icons/notation.svg" alt="Notation"></a>
        </li>

        <?php if ($aPublie == false) { // rien publié aujourd'hui ?>
            <li class="item-publication">
                <a class="publication" href="publication.php" <?php if ($page == 'publication.php') { echo 'aria-current="page"'; } ?>>
                    <img src="images/icons/publication.svg" alt="Publication"></a>
            </li>
        <?php } ?>

        <li>
            <a href="combat.php" <?php if ($page == 'combat.php') { echo 'aria-current="page"'; } ?>>
                <img src="images/icons/combat.svg" alt="Combat"></a>
        </li>
        <li>
            <a href="profil.php" <?php if ($page == 'profil.php') { echo 'aria-current="page"'; } ?>>
                <img src="images/icons/profil.svg" alt="Profil"></a>
        </li>
    </ul>
</nav>

