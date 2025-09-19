<?php

session_start();
if (isset($_SESSION['korisnik_id'])) {
    header('Location: ../stranica.php');
    die();
}

if (!isset($_POST['username'])) {
    header('Location: ../index.php');
    die();
}

$username = $_POST['username'];
$password = $_POST['password'];

$password = hash('sha512', $password);

require_once __DIR__ . '/../tabele/Korisnik.php';
require_once __DIR__ . '/../tabele/Uloga.php';
$korisnik = Korisnik::login($username, $password);
$uloga_admin = Uloga::getByName('admin');
$uloga_izvrsilac = Uloga::getByName('izvrsilac');


if ($korisnik !== null) {
    if ($korisnik->uloga_id === $uloga_admin->id && $korisnik->uloga_id !== null) {
        session_start();
        $_SESSION['korisnik_admin_id'] = $korisnik->id;
        header('Location: ../admin.php');
    } elseif ($korisnik->uloga_id === $uloga_izvrsilac->id && $korisnik->uloga_id !== null) {
        session_start();
        $_SESSION['korisnik_izvrsilac_id'] = $korisnik->id;
        header('Location: ../izvrsilac.php');
    } else {
        session_start();
        $_SESSION['korisnik_id'] = $korisnik->id; //po defaulutu se salje na stranicu koju vide rukovodici, a rukovodioci su svi useri koji nisu admin ili izvrsilac.
        header('Location: ../stranica.php');
    }

} else {
    header('Location: ../index.php?error=login');
}


























/*if($korisnik !== null){
	if($korisnik->uloga_id === $uloga_admin->id){
		session_start();
		$_SESSION['korisnik_admin_id'] = $korisnik->id;
		header('Location: ../admin.php');
	}elseif ($korisnik->uloga_id === $uloga_izvrsilac->id){
		session_start();
		$_SESSION['korisnik_izvrsilac_id'] = $korisnik->id;
		header('Location: ../izvrsilac.php');
	}else {
		session_start();
		$_SESSION['korisnik_id'] = $korisnik->id;
		header('Location: ../stranica.php');
	}

} else {
	header('Location: ../index.php?error=login');
}*/
