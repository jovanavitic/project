<?php
session_start();
if (isset($_SESSION['korisnik_id'])){
	header('Location: stranica.php');
	die();
}
if (isset($_SESSION['korisnik_admin_id'])){
	header('Location: admin.php');
	die();
}
if (isset($_SESSION['korisnik_izvrsilac_id'])){
	header('Location: izvrsilac.php');
	die();
}

?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Login</title>
	<style>
		form {
			width: 50%;
			min-width: 300px;
			padding: 30px;
			margin: auto;
		}
		input {
			padding: 5px;
			width: 100%;
			display: block;
			box-sizing: border-box;
			border-radius: 20px;
			
		}

		body {
			background-color: #ffffcc;
		}

		h2 {
			
			color: #b48608; 
			font-family: 'Droid serif', serif; 
			font-size: 36px; 
			font-style: italic; 
			 	
		}

		p {
			background-color:#b48608;
			color: white;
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

		a{
			color: #b48608; 
			font-family: 'Droid serif', serif; 
			font-size: 25px; 
			font-style: italic; 
			text-decoration: none;

		}

	</style>
</head>
<body>
	<center>
	<h2>Dobrodosli, ulogujte se</h2>
	</center>
	<form action="logika/prijavi_se.php" method="post">
		<input type="text" name="username" placeholder="Username">
		<input type="password" name="password" placeholder="Password">
		<input class="button" type="submit" value="Log in">
		<?php if(isset($_GET['error'])) { ?>
			<p id="error">Username/password su neispravni</p>
	    <?php } ?>
	</form>
	<br><br>

	<center>
	<a href="promena_lozinke2.php">Promena lozinke</a>
	<br><br>
	<a href="registracija.php">Registracija</a>
	</center>
</body>
</html>