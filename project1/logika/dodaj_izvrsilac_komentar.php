<?php

session_start();
if (!isset($_SESSION['korisnik_izvrsilac_id'])) {
    header('Location: ../index.php');
    die();
}

$sadrzaj = $_POST['sadrzaj'];
$zadatak_id = $_POST['zadatak_id'];
$korisnik_izvrsilac_id = $_SESSION['korisnik_izvrsilac_id'];


require_once __DIR__ . '/../Tabele/Komentar.php';
Komentar::upisi($sadrzaj, $zadatak_id, $korisnik_izvrsilac_id);

header('Location: ../izvrsilac.php');

