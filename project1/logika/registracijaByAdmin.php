<?php

if (!isset($_POST['username'])) {
    header('Location: ../index.php');
}

$username = $_POST['username'];
$password = $_POST['password'];
$email = $_POST['email'];
$telefon = $_POST['telefon'];
$datum_rodjenja = $_POST['datum_rodjenja'];
$ime_prezime = $_POST['ime_prezime'];
$uloga_id = $_POST['uloga_id'];
$zadatak_id = $_POST['zadatak_id'];


$password = hash('sha512', $password);

require_once __DIR__ . '/../Tabele/Korisnik.php';
$korisnik_id = Korisnik::registracijaByAdmin($username, $password, $ime_prezime, $email, $telefon, $datum_rodjenja, $uloga_id, $zadatak_id);

header('Location: ../admin.php?admin=korisnici');
