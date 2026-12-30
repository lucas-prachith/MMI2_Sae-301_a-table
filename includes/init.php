<!-- Cette page sert à vérifier si l'utilisateur est connecté ou non
OU si il a déjà publié un plat aujourd'hui, elle va être appeler plusieurs fois sur d'autre pages-->

<!-- Aide par l'IA CLAUDE : https://claude.ai/share/7f75bf2e-9c27-47ca-9838-7ad360d4d992 -->

<?php
session_start(); // retrouve la session

// // pas connecté = direction la page de connexion
// if (!isset($_SESSION['id'])) {  // ! veut dire "ne pas"
//     header('Location: authentification/connect.php');
//     exit;   // arrête tout : rien de privé n'est envoyé
// }

require_once __DIR__ . '/../connexion.php';   // connexion à la base ($db)
date_default_timezone_set('Europe/Paris');    // pour la règle "un plat par jour"

// Si l'utilisateur est connecté on regarde si il a déjà publier un plat aujourd'hui

$connecte = isset($_SESSION['id']);   // true = utilisateur connecté, false = visiteur
$aPublie = false;                     // réponse par défaut (n'a pas encore publié de plat aujourd'hui)

if ($connecte) {                      // on regarde si il a déjà publié son plat du jour seulement si c'est une utilisateur connecté
    $stmt = $db->prepare('SELECT COUNT(*) FROM plats WHERE id_utilisateur = :id AND date_publication = :jour');
    $stmt->bindValue(':id', $_SESSION['id'], PDO::PARAM_INT);
    $stmt->bindValue(':jour', date('Y-m-d'));
    $stmt->execute();
    $aPublie = $stmt->fetchColumn() > 0;
} ;                                         //Récupère le résultat du nombre de plat publié aujourd'hui
                                            //si supérieur à 0, retourne true à la variable (il y a déjà un plat publié dans la journée)
                                            //sinon false, la personne n'a pas publié de plat aujourd'hui
