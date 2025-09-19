<!DOCTYPE html>
<html>
<head>
    <title>Rukovodioci</title>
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
    <h1>Rukovodioc</h1>
    <a class="logout" href="logika/logout.php">Odjavi se</a>

    <nav>
        <ul>
            <li><a href="stranica.php?strana=grupe_zadataka">Grupe zadataka</a></li>
            <li><a href="stranica.php?strana=zadaci">Zadaci</a></li>
            <li><a href="stranica.php?strana=komentari">Komentari</a></li>
            <li><a href="stranica.php?strana=pretraziponaslovu">Pretrazi zadatak po naslovu</a></li>
            <li><a href="stranica.php?strana=pretrazipoprioritetu">Pretrazi zadatak po prioritetu</a></li>

        </ul>
    </nav>


    <?php if (isset($_GET['strana'])) : ?>
		<?php if ($_GET['strana'] === 'grupe_zadataka') : ?>
			<?php require_once __DIR__ . '/rukovodioc/grupe_zadataka.php'; ?>
		<?php elseif ($_GET['strana'] === 'zadaci') : ?>
			<?php require_once __DIR__ . '/rukovodioc/zadaci.php'; ?>
		<?php elseif ($_GET['strana'] === 'komentari') : ?>
			<?php require_once __DIR__ . '/rukovodioc/komentari.php'; ?>
		<?php elseif ($_GET['strana'] === 'pretraziponaslovu') : ?>
			<?php require_once __DIR__ . '/rukovodioc/pretrazi_po_naslovu.php'; ?>
		<?php elseif ($_GET['strana'] === 'pretrazipoprioritetu') : ?>
			<?php require_once __DIR__ . '/rukovodioc/pretrazi_po_prioritetu.php'; ?>
		<?php endif ?>	
	<?php endif ?>

    </body>
</center>
</html>
