<?php
if (!isset($_POST['username'])) {
    header('Location: ../registracija.php');
    die();
}

$username = $_POST['username'];
$password = $_POST['password'];
$password_r = $_POST['password_r'];
$email = $_POST['email'];
$ime_prezime = $_POST['ime_prezime'];
$telefon = $_POST['telefon'];
$datum_rodjenja = $_POST['datum_rodjenja'];

$password = hash('sha512', $password);

require_once __DIR__ . '/../tabele/Korisnik.php';
$korisnik_id = Korisnik::registracija($username, $password, $email, $ime_prezime, $telefon, $datum_rodjenja);

if ($korisnik_id !== false)


    header('Location: ../registracija.php?register=true');


else
    header('Location: ../registracija.php?error=podaci');
