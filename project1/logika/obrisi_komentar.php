<?php
session_start();
if (!isset($_SESSION['korisnik_id']) && !isset($_SESSION['korisnik_admin_id'])) {
    header('Location: ../index.php');
    die();
}

require_once __DIR__ . '/../Tabele/Komentar.php';

try {
    Komentar::obrisi($_POST['id']);
    echo '{"status":"uspesno"}';
} catch (Exception $ex) {
    echo '{"status":"' . $ex->getMessage() . '"}';
}