<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registration</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        function ogranicenje() {
        var username = document.getElementById("un").value;
        var error1 = document.getElementById("error1");
        error1.innerHTML = "";
        var granica = /^[a-zA-Z0-9_]{3,30}$/;
        if (!granica.test(username)) {
            error1.innerHTML = "Korisnicko ime sme da sadrzi samo mala i velika slova egleskog alfabeta, cifre i tacku, najmanje 3 a najvise 30 karaktera.";
        }
    }

    </script>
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
            background-color: #b48608;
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

        a {
            background-color: #b48608;
            color: white;
            font-size: 30px;
            text-decoration: none;
            border-radius: 20px;
            padding: 5px;
        }


    </style>
</head>
<body>
<center>
    <h2>Dobrodosli, registrujte se</h2>
</center>
<form action="logika/registruj_se.php" method="post">
    <input onblur="ogranicenje()" id="un" type="text" name="username" placeholder="Unesite username">
    <input type="password" name="password" placeholder="Unesite password">
    <input type="password" name="password_r" placeholder="Unesite ponovljeni password">
    <input type="email" name="email" placeholder="Unesite email">
    <input type="text" name="ime_prezime" placeholder="Unesite ime i prezime">
    <input type="text" name="telefon" placeholder="Unesite telefon">
    <input type="text" name="datum_rodjenja" placeholder="Unesite datum rodjenja">
    <input class="button" type="submit" value="Register">
    <br>

    <span id="error1"></span>

    <?php if (isset($_GET['error'])) :?>
    <p id="error"> Vec postoji korisnik sa tim korisnickim imenom ili emailom </p>
    <?php endif ?>


</form>
<?php if (isset($_GET['register'])) :?>
<center><p id="success"> Registracija je uspela. Ulogujte se.</p>

    <a href="index.php">Login</a>
    
</center>

<?php endif ?>

</body>
</html>