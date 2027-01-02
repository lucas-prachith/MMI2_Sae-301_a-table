<?php require_once __DIR__ . '/includes/init.php'; ?>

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

// les commentaires des plats affichés, rangés par plat
$commentaires = [];
if ($plats) {
    $ids = array_column($plats, 'id_plat');
    $trous = implode(',', array_fill(0, count($ids), '?'));   // un "?" par plat
    $stmt = $db->prepare("SELECT c.*, u.pseudo
                          FROM commentaire c
                          JOIN utilisateur u ON u.id_utilisateur = c.id_utilisateur
                          WHERE c.id_plat IN ($trous)
                          ORDER BY c.id_commentaire");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $com) {
        $commentaires[$com['id_plat']][] = $com;
    }
}
$aRouvrir = (int) ($_GET['com'] ?? 0);   // panneau à rouvrir après un envoi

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

    <?php if ($aPublie) { // seulement si tu as publié aujourd'hui ?>
    <a class="lancer-combat" href="combat.php">⚔️ Lancer un combat ⚔️</a>
<?php } ?>

    <?php if (!$plats) { ?>
        <p>Aucun plat publié pour le moment.</p>
    <?php } ?>

    <?php foreach ($plats as $plat) { // une carte par plat
        $date = $plat['date_publication'] === date('Y-m-d')
              ? "Aujourd'hui" : date('d/m/Y', strtotime($plat['date_publication']));

                      $id = (int) $plat['id_plat'];            // numéro de ce plat
        $liste = $commentaires[$id] ?? [];       // ses commentaires (vide s'il n'y en a pas)
    ?>
        <article class="plat">
            <header class="plat-entete">
                <span class="auteur">
                    <img class="avatar" src="images/icons/profil.svg" alt="">
                    <strong><?= e($plat['pseudo']) ?></strong>
                </span>
                <span><?= $date ?></span>
            </header>

            <h2><?= e($plat['nom_plat']) ?></h2>
            <div class="plat-photo">
            <img src="<?= e($plat['photo']) ?>" alt="Photo du plat <?= e($plat['nom_plat']) ?>">

             <?php if ($connecte) { // si connecté ?>
                <button type="button" class="ouvrir-com" data-panneau="com-<?= $id ?>" aria-label="Commentaires">
                    <img class="icon-com"src="images/icons/commentaire.svg" alt="">
                </button>
            <?php } ?>
            </div>

            <p class="etiquettes">
                <span><?= e($plat['type']) ?></span>
                <?php if ($plat['mots_cles']) { ?><span><?= e($plat['mots_cles']) ?></span><?php } ?>
            </p>

            <details> <!-- "voir plus" sans JavaScript -->
                <summary>Voir plus</summary>
                <p><strong>Ingrédients :</strong> <?= e($plat['ingredients']) ?></p>
                <p><strong>Description :</strong> <?= e($plat['description']) ?></p>
            </details>


<!-- le panneau : fermé tant qu'on ne clique pas -->
            <dialog class="commentaires" id="com-<?= $id ?>" aria-labelledby="titre-<?= $id ?>"
                    <?= $aRouvrir === $id ? 'data-rouvrir' : '' ?>>
                <div class="com-entete">
                    <h3 id="titre-<?= $id ?>"><?= count($liste) ?> commentaire(s)</h3>
                    <form method="dialog"><button aria-label="Fermer">✕</button></form>
                </div>

                <ul class="com-liste">
                    <?php foreach ($liste as $com) { ?>
                        <li>
                            <strong><?= e($com['pseudo']) ?></strong>
                            <span><?= date('d/m/Y', strtotime($com['date_commentaire'])) ?></span>
                            <p><?= e($com['contenu']) ?></p>
                        </li>
                    <?php } ?>
                </ul>

                <?php if ($connecte) { ?>
                    <form class="com-form" action="traite_commentaire.php" method="POST">
                        <input type="hidden" name="id_plat" value="<?= $id ?>">
                        <label for="texte-<?= $id ?>">Un p'tit commentaire ?</label>
                        <textarea id="texte-<?= $id ?>" name="contenu" maxlength="250" required></textarea>
                        <button type="submit">Envoyer</button>
                    </form>
                <?php } else { ?>
                    <p class="com-form"><a href="authentification/connect.php">Connecte-toi</a> pour commenter.</p>
                <?php } ?>
            </dialog>


        </article>
    <?php } ?>
</div>

</main>
<?php require __DIR__ . '/includes/footer.php'; ?>

<script src="js/commentaire.js"></script>

</body>
