<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Promena lozinke</title>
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

		label {
			color: #b48608; 
			font-family: 'Droid serif', serif; 
			font-size: 20px; 
			font-style: italic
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

	</style>
	


</head>
<body>
	<center><h2>Promenite password</h2></center>
	<form action="logika/promeni_lozinku.php" method="post">
		<input type="text" name="username" placeholder="Korisnicko ime">
		<input type="password" name="new_password" placeholder="Nova lozinka">
		<input type="password" name="new_password_repeat" placeholder="Ponoviti novu lozinku">
		<input class="button" type="submit" value="Promeni lozinku">
		<?php if(isset($_GET['error'])) { ?>
			<p id="error">Nove lozinke se ne podudaraju</p>
		<?php } ?>
	</form>


</body>
</html>