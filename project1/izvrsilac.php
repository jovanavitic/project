<?php

require_once __DIR__ . '/Tabele/Korisnik.php';
require_once __DIR__ . '/Tabele/Zadatak.php';
require_once __DIR__ . '/Tabele/Komentar.php';

session_start();
$id = $_SESSION['korisnik_izvrsilac_id'];
$korisnik = Korisnik::getById($id, 'korisnici', 'Korisnik');
$zadatak_id = $korisnik->zadatak_id;
$zadatak = Zadatak::getById($zadatak_id, 'zadaci', 'Zadatak');
$komentari = Komentar::getAll();

?>


<!DOCTYPE html>
<html>
<head>
	<title>Izvrsilac</title>
		<style>
			form {
			width: 50%;
			min-width: 300px;
			padding: 30px;
			margin: auto;
			
		}
			input, textarea {
			padding: 5px;
			width: 100%;
			display: block;
			box-sizing: border-box;
			border-radius: 20px;		
		}
		h1 {
			
			color: #b48608; 
			font-family: 'Droid serif', serif; 
			font-size: 36px; 
			font-style: italic; 
		}

		h2,h3 {
			
			color: #b48608; 
			font-family: 'Droid serif', serif; 
			font-size: 25px; 
			font-style: italic; 
			
		}



		body {
			background-color: #ffffcc;
		}

		.logout {
			color:#996600; 
			font-family: 'Droid serif', serif; 
			font-size: 25px; 
			font-style: italic; 
			text-decoration: none;
		}

		p {
			display: inline-block;
		}

		.button {
			  background-color: #b48608;
			  color: white;
			  border-color: #ffcccc;
			  cursor: pointer; 
			  font-size: 20px;
			  font-family: 'Droid serif', serif; 
			  font-style: italic; 
		}

		.komentari {
			border: solid 1px black;
			padding: 2em;
			background-color: #b48608;
			border-radius: 30px;

		}

		.komentar {
			border:solid 1px black;
			margin-bottom: 0.5em;
			background-color:#ffffcc;
			border-radius: 30px;
		}

		.komentar p {
			margin: 0;
			padding: 1em;
			font-size: 20px;
			
		}

		p {
			font-family: 'Droid serif', serif; 
			font-style: italic;
			font-size: 20px;
			padding: 20px;
		}

		img {
    		width: 150px;
    		height: 150px;
    		object-fit: cover;
    	}


		
	

	</style>
</head>
<center>
<body>
<h1>Izvrsilac</h1>
<a class="logout" href="logika/logout.php">Odjavi se</a>
<h2>Vas zadatak</h2>

				<p>
		    		<img src="<?= $zadatak->slika?>" alt="<?= $zadatak->naslov?>">
		        </p>
				<p><?=$zadatak->naslov?></p>
				<p><?=$zadatak->opis?></p>
				<p><?=$zadatak->getGrupuZadataka()->naziv_grupe?></p>
		        <p><input type="radio" name="rad" id="r3"><label for="r3">Zavrsen</label></p>	 			
<br>
<h3>Dodajte komentar za ovaj zadatak</h3>
<div>
<form class="form" action="logika/dodaj_izvrsilac_komentar.php" method="post">
	<textarea name="sadrzaj" id="sadrzaj" placeholder="Ostavite komentar"></textarea>
	<input type="hidden" name="zadatak_id" value="<?=$zadatak->id?>">
	<input class="button" type="submit" value="Snimi">

</form>
<br>	
</div>


<div class="komentari">

		<?php foreach ($komentari as $komentar) :?>
			
			<?php if( $komentar->getKorisnik()->getUloga()->naziv === 'izvrsilac'):?>
			<div class="komentar">
				<p><?=$komentar->getKorisnik()->ime_prezime?></p>	
				<p><?=$komentar->formatirano_vreme()?></p>
				<div>
				<p><?=$komentar->sadrzaj?></p>
				</div>				
			</div>
		<?php endif ?>
		
		<?php endforeach ?>	 
</div>
</body>
</center>
</html>