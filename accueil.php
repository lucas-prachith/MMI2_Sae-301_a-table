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
require_once __DIR__ . '/includes/init.php';

// les 20 derniers plats, avec leur auteur et leur mot-clé (visibles aussi par les visiteurs)
$plats = $db->query(
    'SELECT p.*, u.pseudo, GROUP_CONCAT(t.nom_tag) AS mots_cles
     FROM plats p
     JOIN utilisateur u ON u.id_utilisateur = p.id_utilisateur
     LEFT JOIN met_les_tags m ON m.id_plat = p.id_plat
     LEFT JOIN tag t ON t.id_tag = m.id_tag
     GROUP BY p.id_plat
     ORDER BY p.date_publication DESC, p.id_plat DESC
     LIMIT 20'
)->fetchAll(PDO::FETCH_ASSOC);

// protège un texte venant de la base avant de l'afficher
function e($texte) {
    return htmlspecialchars($texte ?? '');
}

$titre = 'Accueil';
?>

  <main id="contenu">

<div class="fil">
        <?php
// var_dump($_SESSION);
if (isset($_SESSION['pseudo'])){?>

<div class="bonjour-container"><span class="bonjour">Salut <?php echo $_SESSION['pseudo'];?></span></div>

<?php
}
?>
    
    <h1>Les posts du moment</h1>

    <?php if (!$plats) { ?>
        <p>Aucun plat publié pour le moment.</p>
    <?php } ?>

    <?php foreach ($plats as $plat) { // une carte par plat
        $date = $plat['date_publication'] === date('Y-m-d')
              ? "Aujourd'hui" : date('d/m/Y', strtotime($plat['date_publication']));
    ?>
        <article class="plat">
            <header class="plat-entete">
                <strong><?= e($plat['pseudo']) ?></strong>
                <span><?= $date ?></span>
            </header>

            <h2><?= e($plat['nom_plat']) ?></h2>
            <img src="<?= e($plat['photo']) ?>" alt="Photo du plat <?= e($plat['nom_plat']) ?>">

            <p class="etiquettes">
                <span><?= e($plat['type']) ?></span>
                <?php if ($plat['mots_cles']) { ?><span><?= e($plat['mots_cles']) ?></span><?php } ?>
            </p>

            <details> <!-- "voir plus" sans JavaScript -->
                <summary>Voir plus</summary>
                <p><strong>Ingrédients :</strong> <?= e($plat['ingredients']) ?></p>
                <p><strong>Description :</strong> <?= e($plat['description']) ?></p>
            </details>
        </article>
    <?php } ?>
</div>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
