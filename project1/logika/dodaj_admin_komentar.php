<?php

session_start();
if (!isset($_SESSION['korisnik_admin_id'])) {
    header('Location: ../index.php');
    die();
}

$sadrzaj = $_POST['sadrzaj'];
$zadatak_id = $_POST['zadatak_id'];
$korisnik_admin_id = $_SESSION['korisnik_admin_id'];


require_once __DIR__ . '/../Tabele/Komentar.php';
Komentar::upisi($sadrzaj, $zadatak_id, $korisnik_admin_id);

header('Location: ../admin.php?admin=komentari');
