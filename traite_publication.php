<?php
require_once __DIR__ . '/includes/init.php';   // session, base ($db), $connecte, $aPublie

// Renvoie au formulaire avec un code d'erreur, puis arrête tout
function refuser($code) {
    header("Location: publication.php?err=$code");
    exit;
}

// Lit un champ texte : jamais de tableau, sans espaces autour
function champ($nom) {
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? trim(str_replace("\r\n", "\n", $valeur)) : '';
}

// ===== 1. A-t-on le droit de publier ? =====
if (!$connecte) {
    header('Location: authentification/connect.php');
    exit;
}
if ($aPublie) {                                   // un seul plat par jour
    header('Location: accueil.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {      // fichier ouvert à la main
    header('Location: publication.php');
    exit;
}

// ===== 2. Les textes sont-ils corrects ? (mêmes limites que la base) =====
$nom         = champ('nom_plat');
$type        = champ('type');
$mot_cle     = champ('mot_cle');
$description = champ('description');
$ingredients = champ('ingredients');

if ($nom === '' || $ingredients === ''
    || !in_array($type, ['Entrée', 'Plat', 'Dessert'], true)
    || mb_strlen($nom) > 50 || mb_strlen($mot_cle) > 50
    || mb_strlen($ingredients) > 150 || mb_strlen($description) > 250) {
    refuser('champs');
}

// ===== 3. La photo est-elle bien une image ? =====
$photo = $_FILES['photo'] ?? null;
if (!$photo || $photo['error'] !== UPLOAD_ERR_OK || $photo['size'] > 8 * 1024 * 1024) {
    refuser('photo');                             // absente, ou plus de 8 Mo
}
// on regarde le CONTENU du fichier, pas son nom (un nom peut mentir)
$extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
$format = mime_content_type($photo['tmp_name']);
if (!isset($extensions[$format])) {
    refuser('photo');
}

// ===== 4. Ranger la photo =====
$dossier = __DIR__ . '/images/plats';
if (!is_dir($dossier)) {
    mkdir($dossier, 0755, true);                  // crée le dossier la première fois
}
$fichier = bin2hex(random_bytes(16)) . '.' . $extensions[$format]; // nom unique au hasard
if (!move_uploaded_file($photo['tmp_name'], "$dossier/$fichier")) {
    refuser('serveur');
}

// ===== 5. Enregistrer dans la base : tout, ou rien =====
try {
    $db->beginTransaction();

    $stmt = $db->prepare('INSERT INTO plats (photo, nom_plat, date_publication, type, ingredients, description, id_utilisateur)
                          VALUES (:photo, :nom, :jour, :type, :ingredients, :description, :id)');
    $stmt->execute([
        ':photo'       => "images/plats/$fichier",  // la base garde le chemin, pas l'image
        ':nom'         => $nom,
        ':jour'        => date('Y-m-d'),
        ':type'        => $type,
        ':ingredients' => $ingredients,
        ':description' => $description,
        ':id'          => $_SESSION['id'],
    ]);
    $id_plat = $db->lastInsertId();

    if ($mot_cle !== '') {
        // crée le mot-clé, ou récupère son numéro s'il existe déjà
        $stmt = $db->prepare('INSERT INTO tag (nom_tag) VALUES (:nom)
                              ON DUPLICATE KEY UPDATE id_tag = LAST_INSERT_ID(id_tag)');
        $stmt->execute([':nom' => $mot_cle]);
        $id_tag = $db->lastInsertId();

        // relie le plat à son mot-clé
        $stmt = $db->prepare('INSERT INTO met_les_tags (id_plat, id_tag) VALUES (:plat, :tag)');
        $stmt->execute([':plat' => $id_plat, ':tag' => $id_tag]);
    }

    $db->commit();                                // valide les écritures
} catch (PDOException $erreur) {
    $db->rollBack();                              // annule tout
    unlink("$dossier/$fichier");                  // supprime la photo orpheline
    error_log($erreur->getMessage());             // le détail reste côté serveur
    refuser('serveur');
}

header('Location: accueil.php');
exit;
