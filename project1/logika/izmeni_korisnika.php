<?php

session_start();
if (!isset($_SESSION['korisnik_admin_id'])) {
    header('Location: ../index.php');
    die();
}

require_once __DIR__ . '/../Tabele/Korisnik.php';
$username = $_POST['username'];
$ime_prezime = $_POST['ime_prezime'];
$email = $_POST['email'];
$telefon = $_POST['telefon'];
$datum_rodjenja = $_POST['datum_rodjenja'];

if (empty($_POST['zadatak_id'])) {
    $zadatak_id = null;
} else {
    $zadatak_id = $_POST['zadatak_id'];
}

if (empty($_POST['uloga_id'])) {
    $uloga_id = null;
} else {
    $uloga_id = $_POST['uloga_id'];
}

$korisnik_id = $_POST['korisnik_id'];

Korisnik::izmeni($korisnik_id, $username, $ime_prezime, $email, $telefon, $datum_rodjenja, $zadatak_id, $uloga_id);

header('Location: ../admin.php?admin=korisnici');