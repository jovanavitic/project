<?php
session_start();
if (!isset($_SESSION['korisnik_id']) && !isset($_SESSION['korisnik_admin_id'])) {
    header('Location: ../index.php');
    die();
}

require_once __DIR__ . '/../Tabele/Zadatak.php';
$naslov = $_POST['naslov'];
$opis = $_POST['opis'];
$prioritet_z = $_POST['prioritet_z'];
$grupa_zadataka_id = $_POST['grupa_zadataka_id'];

if (empty($_FILES['slika'])) {
    $slika = null;
} else {
    require_once __DIR__ . '/../includes/Upload.php';

    $upload = Upload::factory('/../slike');
    $upload->file($_FILES['slika']);
    $upload->set_allowed_mime_types(['jpg/jpeg', 'image/png', 'image/gif']);
    $upload->set_max_file_size(2);
    $upload->set_filename($_FILES['slika']['name']);
    $upload->save();
    $slika = 'slike/' . $_FILES['slika']['name'];

}


Zadatak::dodaj($naslov, $opis, $prioritet_z, $grupa_zadataka_id, $slika);


if (isset($_SESSION['korisnik_id'])) {
    header('Location: ../stranica.php?strana=zadaci');
}


if (isset($_SESSION['korisnik_admin_id'])) {
    header('Location: ../admin.php?admin=zadaci');
}



	