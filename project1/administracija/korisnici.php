<?php
require_once __DIR__ . '/../Tabele/Korisnik.php';
require_once __DIR__ . '/../Tabele/Uloga.php';
require_once __DIR__ . '/../Tabele/Zadatak.php';
$korisnici = Korisnik::getAll();
$uloge = Uloga::getAll();
$zadaci = Zadatak::getAll();
?>


    <!DOCTYPE html>
<html>
<head>
    <title>Unos i izmena korisnika</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        $(function () {
            $('.izmena').on('click', function () {
                var id = $(this).attr('id').split('_')[1];
                var red = $(this).parent().parent();
                var username = red.find('td')[1].innerHTML;
                var email = red.find('td')[2].innerHTML;
                var ime_prezime = red.find('td')[3].innerHTML;
                var telefon = red.find('td')[4].innerHTML;
                var datum_rodjenja = red.find('td')[5].innerHTML;
                var uloga_id = red.find('td')[6].getAttribute('data-ulogaid');
                var zadatak_id = red.find('td')[7].getAttribute('data-zadatakid');
                $('#username').val(username);
                $('#email').val(email);
                $('#ime_prezime').val(ime_prezime);
                $('#telefon').val(telefon);
                $('#datum_rodjenja').val(datum_rodjenja);
                $('#korisnik_id').val(id);
                $('#uloga_id').val(uloga_id);
                $('#zadatak_id').val(zadatak_id);
                $('form').attr('action', 'logika/izmeni_korisnika.php');


            })

            $('.brisanje').on('click', function () {
                var id = $(this).attr('id').split('_')[1];
                var red = $(this).parent().parent();
                $.ajax({
                    'url': 'logika/obrisi_korisnika.php',
                    'method': 'post',
                    'data': {
                        'id': id
                    },
                    'success': function (poruka) {
                        var p = JSON.parse(poruka);
                        if (p.status === 'uspesno') {
                            red.remove();
                        } else {
                            alert('Doslo je do greske');
                        }
                    }
                })
            });
        })
    </script>
    <style>
        form {
            width: 50%;
            min-width: 300px;
            padding: 30px;
            margin: auto;

        }

        input, select {
            padding: 5px;
            width: 100%;
            display: block;
            box-sizing: border-box;
            border-radius: 20px;
        }

        body {
            background-color: #ffffcc;
        }

        .button, button {
            background-color: #b48608;
            color: white;
            border-color: #ffcccc;
            cursor: pointer;
            font-size: 20px;
            font-family: 'Droid serif', serif;
            font-style: italic;
        }


        h2 {


            color: #b48608;
            font-family: 'Droid serif', serif;
            font-size: 36px;
            font-style: italic;

        }

        table {
            position: absolute;
            left: 18%;
            width: 60%;
            border-collapse: collapse;
            border-radius: 12px 12px 0px 0px;
            box-shadow: 0px 2px 12px rgba(32, 32, 32, .3);
            background: #fafafa;
            text-align: center;
        }

        th, td {
            padding: 12px 15px;
        }

        th {
            background: #b48608;
            color: white;
            text-transform: uppercase;
            font-family: 'Droid serif', serif;
            font-style: italic;
        }

        td {
            font-family: 'Droid serif', serif;
            font-style: italic;
        }


    </style>
</head>
<body>
<center>
    <h2>Registracija korisnika</h2>
    <form action="logika/registracijaByAdmin.php" method="post">
        <input type="text" name="username" id="username" placeholder="Unesite username">

        <input type="email" name="email" id="email" placeholder="Unesite email">

        <input type="password" name="password" id="password" placeholder="Unesite password">
        <input type="text" name="ime_prezime" id="ime_prezime" placeholder="Unesite ime i prezime">

        <input type="number" name="telefon" id="telefon" placeholder="Unesite telefon">

        <input type="text" name="datum_rodjenja" id="datum_rodjenja" placeholder="Unesite datum rodjenja">

        <select name="uloga_id" id="uloga_id">
            <?php foreach ($uloge as $uloga) :?>
            <option value="<?=$uloga->id?>"> <?=$uloga->naziv?></option>
            <?php endforeach ?>
        </select>

        <select name="zadatak_id" id="zadatak_id">
            <?php foreach ($zadaci as $zadatak) :?>
            <option value="<?=$zadatak->id?>"> <?=$zadatak->naslov?></option>
            <?php endforeach ?>
        </select>

        <input class="button" type="submit" value="Unesite korisnika">
        <input type="hidden" name="korisnik_id" id="korisnik_id">
    </form>
    <br>
</center>
<center>
    <table>
        <thead>
        <tr>
            <th>Id</th>
            <th>Username</th>
            <th>Email</th>
            <th>Ime i prezime</th>
            <th>Telefon</th>
            <th>Datum rodjenja</th>
            <th>Uloga</th>
            <th>Zadatak</th>
            <th>Izmeni</th>
            <th>Obrisi</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($korisnici as $korisnik) :?>
        <tr>
            <td><?=$korisnik->id?></td>
            <td><?=$korisnik->username?></td>
            <td><?=$korisnik->email?></td>
            <td><?=$korisnik->ime_prezime?></td>
            <td><?=$korisnik->telefon?></td>
            <td><?=$korisnik->datum_rodjenja?></td>

            <?php if($korisnik->uloga_id !== null) :?>
            <td data-ulogaid="<?=$korisnik->getUloga()->id ?>">
                <?=$korisnik->getUloga()->naziv?>
            </td>
            <?php else :?>
            <td></td>
            <?php endif?>

            <?php if($korisnik->zadatak_id !== null) :?>
            <td data-zadatakid="<?=$korisnik->getZadatak()->id ?>">
                <?=$korisnik->getZadatak()->naslov?>
            </td>
            <?php else :?>
            <td></td>
            <?php endif?>

            <td>
                <button id="izmeni_<?= $korisnik->id ?>" class="izmena">Izmeni</button>
            </td>
            <td>
                <button id="obrisi_<?= $korisnik->id ?>" class="brisanje">Obrisi</button>
            </td>
        </tr>
        <?php endforeach ?>
        </tbody>

    </table>
    <br><br><br><br><br>
</center>


</body>
</html>