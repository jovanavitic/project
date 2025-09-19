<?php

session_start();
if (!isset($_SESSION['korisnik_id'])) {
    header('Location: ../index.php');
    die();
}

require_once __DIR__ . '/../tabele/Zadatak.php';
$naslov = $_POST['naslov'];
$opis = $_POST['opis'];
$prioritet_z = $_POST['prioritet_z'];
$grupa_zadataka_id = $_POST['grupa_zadataka_id'];

if (empty($_FILES['slika']['name'])) {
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


$zadatak_id = $_POST['zadatak_id'];

Zadatak::izmeni($zadatak_id, $naslov, $opis, $prioritet_z, $grupa_zadataka_id, $slika);

header('Location: ../stranica.php?strana=zadaci');