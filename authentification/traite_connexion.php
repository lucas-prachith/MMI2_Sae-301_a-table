<?php
session_start();

require "../connexion.php";
// $db=new PDO('mysql:host=localhost;dbname=tp2_session;port=3306;charset=utf8', 'root', '') or die ("erreur de connexion");
$db->query('SET NAMES utf8');
$requete = "SELECT * FROM utilisateur WHERE email=:email";
$stmt=$db->prepare($requete);
$stmt->bindParam('email', $_POST["email"], PDO::PARAM_STR);
$stmt->execute();

if ($result=$stmt->fetch(PDO::FETCH_ASSOC)){
    if (password_verify($_POST["mdp"],$result["mot_de_passe"])){
		$_SESSION['email']=$result['email'];
		$_SESSION['id']=$result['id_utilisateur'];
        $_SESSION['pseudo'] = $result['pseudo'];
		header ('Location:../accueil.php');
	} else {
		header ('Location:connect.php?err=mdp');}

} else {
	header ('Location:connect.php?err=email');}
?>