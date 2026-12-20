<?php
session_start();

require "/../connexion.php";
// $db=new PDO('mysql:host=localhost;dbname=tp2_session;port=3306;charset=utf8', 'root', '') or die ("erreur de connexion");
$db->query('SET NAMES utf8');
$requete = "SELECT * FROM utilisateurs WHERE login=:login";
$stmt=$db->prepare($requete);
$stmt->bindParam('login', $_GET["login"], PDO::PARAM_STR);
$stmt->execute();

if ($result=$stmt->fetch(PDO::FETCH_ASSOC)){
    if (password_verify($_GET["mdp"],$result["mot_de_passe"])){
		$_SESSION['login']=$result['login'];
		$_SESSION['id']=$result['Id_utilisateur'];
		header ('Location:index.php');
	} else {
		header ('Location:login.php?err=mdp');}

} else {
	header ('Location:login.php?err=login');}
?>