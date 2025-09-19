<?php

session_start();
if (!isset($_SESSION['korisnik_id']) && !isset($_SESSION['korisnik_admin_id'])) {
    header('Location: ../index.php');
    die();
}


require_once __DIR__ . '/../tabele/Grupa.php';
$naziv_grupe = $_POST['naziv_grupe'];


$id = $_POST['grupa_id'];

Grupa::izmeni($id, $naziv_grupe);

if (isset($_SESSION['korisnik_id'])) {
    header('Location: ../stranica.php?strana=grupe_zadataka');
}


if (isset($_SESSION['korisnik_admin_id'])) {
    header('Location: ../admin.php?admin=grupe_zadataka');
}
