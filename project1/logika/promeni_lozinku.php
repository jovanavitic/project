<?php
if (!isset($_POST['username'])) {
    header('Loaction: ../index.php');
    die();
}

$username = $_POST['username'];
$new_password = $_POST['new_password'];
$new_password_repeat = $_POST['new_password_repeat'];


$new_password = hash('sha512', $new_password);
$new_password_repeat = hash('sha512', $new_password_repeat);

require_once __DIR__ . '/../tabele/Korisnik.php';

if ($new_password !== $new_password_repeat) {
    header('Location: ../promena_lozinke.php?error=login');
} else {
    Korisnik::change_password($username, $new_password);
    header('Location: ../index.php');
}

