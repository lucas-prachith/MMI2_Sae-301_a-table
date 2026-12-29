<?php

session_start();

// require "/../connexion.php"; 

$db=new PDO('mysql:host=localhost;dbname=sae301_battlefood;port=3306;charset=utf8', 'root', '') or die ("erreur de connexion");

$db->query('SET NAMES utf8');

$requete = "SELECT * FROM utilisateur WHERE pseudo=:pseudo";
$stmt=$db->prepare($requete);
$stmt->bindParam('pseudo', $_POST["pseudo"], PDO::PARAM_STR);
$stmt->execute();

//on vérifie que le pseudo n'est pas déjà utiliser dans la base
//Si le fetch marche ca veut dire que le pseudo est déjà utiliser
//si le fetch marche pas ca veut dire que le pseudo n'est pas utilisé
if ($utilisateur=$stmt->fetch(PDO::FETCH_ASSOC)){

//on renvoie sur la page avec erreur de pseudo
header('Location:inscription.php?err=pseudo');
}

//on vérifie cette fois ci le mail
if ($utilisateur['email'] == $_POST['email']) {
        header('Location: inscription.php?err=email');
}

else {
$requete= "INSERT INTO utilisateur (pseudo, email, mot_de_passe, date_inscription)  VALUES (:pseudo,:email,:mdp,:date_inscription)";
$stmt= $db->prepare($requete);
$stmt->bindValue(':pseudo',$_POST["pseudo"] , PDO::PARAM_STR); 
$stmt->bindValue(':email',$_POST["email"] , PDO::PARAM_STR); 
$hash= password_hash($_POST["mdp"],PASSWORD_DEFAULT);
$stmt->bindValue(':mdp',$hash , PDO::PARAM_STR); 
$stmt->bindValue(':date_inscription', date('Y-m-d'), PDO::PARAM_STR);
$stmt->execute();
header('Location:../index.php');
}
?>