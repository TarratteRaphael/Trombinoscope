<?php

$file = $_FILES['pic'];
$tmp = $file['tmp_name'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$allowedExt  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];


if ($file['error'] !== UPLOAD_ERR_OK) {
    die('Erreur upload.');
}
if ($file['size'] > 10_000_000) {
    die('Image trop grande.');
}
if (!in_array($ext, $allowedExt)) {
    die('Extension invalide.');
}
if (!getimagesize($tmp)) {
    die('Fichier invalide.');
}

$newName = 'Trombinoscope_LA_MANU_' . uniqid() . '.' . $ext;
move_uploaded_file($tmp, '/uploads/' . $newName);

echo 'Succès : ' . $newName;