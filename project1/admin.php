<!DOCTYPE html>
<html>
<head>
    <title>Stranica</title>
    <style>
        h1 {

            color: #b48608;
            font-family: 'Droid serif', serif;
            font-size: 36px;
            font-style: italic;
        }


        body {
            background-color: #ffffcc;
        }


        .logout {
            color: #996600;
            font-family: 'Droid serif', serif;
            font-size: 25px;
            font-style: italic;
            text-decoration: none;
        }

        li {
            list-style-type: none;
            display: inline-block;
            margin: 15px;
        }

        li > a {
            color: #b48608;
            font-family: 'Droid serif', serif;
            font-size: 25px;
            font-style: italic;
            text-decoration: none;


        }

    </style>
</head>
<center>
    <body>
    <h1>Administrator</h1>

    <nav>
        <ul>
            <li><a href="admin.php?admin=korisnici">Korisnici</a></li>
            <li><a href="admin.php?admin=uloge">Uloge korisnika</a></li>
            <li><a href="admin.php?admin=grupe_zadataka">Grupe zadataka</a></li>
            <li><a href="admin.php?admin=zadaci">Zadaci</a></li>
            <li><a href="admin.php?admin=komentari">Komentari</a></li>


        </ul>
    </nav>
    <a class="logout" href="logika/logout.php">Odjavi se</a>


    <?php if (isset($_GET['admin'])) : ?>
		<?php if ($_GET['admin'] === 'grupe_zadataka') : ?>
			<?php require_once __DIR__ . '/administracija/grupe_zadataka.php'; ?>
		<?php elseif ($_GET['admin'] === 'zadaci') : ?>
			<?php require_once __DIR__ . '/administracija/zadaci.php'; ?>
		<?php elseif ($_GET['admin'] === 'komentari') : ?>
			<?php require_once __DIR__ . '/administracija/komentari.php'; ?>
		<?php elseif ($_GET['admin'] === 'korisnici') : ?>
			<?php require_once __DIR__ . '/administracija/korisnici.php'; ?>
		<?php elseif ($_GET['admin'] === 'uloge') : ?>
			<?php require_once __DIR__ . '/administracija/uloge.php'; ?>
		<?php endif ?>	
	<?php endif ?>


    </body>
</center>

</html>