<?php
require_once __DIR__ . '/includes/init.php';

// un visiteur ne peut pas commenter, même en contournant le formulaire
if (!$connecte) {
    header('Location: authentification/connect.php');
    exit;
}

$id_plat = (int) ($_POST['id_plat'] ?? 0);                 // forcé en nombre entier
$contenu = $_POST['contenu'] ?? '';
$contenu = is_string($contenu) ? trim(str_replace("\r\n", "\n", $contenu)) : '';

// le plat existe-t-il vraiment ?
$stmt = $db->prepare('SELECT COUNT(*) FROM plats WHERE id_plat = :plat');
$stmt->execute([':plat' => $id_plat]);

if (!$stmt->fetchColumn() || $contenu === '' || mb_strlen($contenu) > 250) { // 250 : limite de la base
    header('Location: accueil.php');
    exit;
}

$stmt = $db->prepare('INSERT INTO commentaire (contenu, date_commentaire, id_plat, id_utilisateur)
                      VALUES (:contenu, :jour, :plat, :id)');
$stmt->execute([
    ':contenu' => $contenu,
    ':jour'    => date('Y-m-d'),
    ':plat'    => $id_plat,
    ':id'      => $_SESSION['id'],
]);

header("Location: accueil.php?com=$id_plat");              // revient et rouvre le panneau
exit;