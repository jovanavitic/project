<?php
require_once __DIR__ . '/../Tabele/Komentar.php';
require_once __DIR__ . '/../Tabele/Zadatak.php';
$komentari = Komentar::getAll();
$zadaci = Zadatak::getAll();
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(function () {
        $('.brisanje').on('click', function () {
            location.reload(true);
            var id = $(this).attr('id').split('_')[1];
            var red = $(this).parent().parent();
            $.ajax({
                'url': 'logika/obrisi_komentar.php',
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
<script>
    $(function () {
        $('.brisanje').on('click', function () {
            location.reload(true);
            var id = $(this).attr('id').split('_')[1];
            var red = $(this).parent().parent();
            $.ajax({
                'url': 'logika/obrisi_komentar.php',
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

    input, textarea, select {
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
<h2>Komentari</h2>
<form action="logika/dodaj_komentar.php" method="post">
    <textarea name="sadrzaj" id="sadrzaj" placeholder="Ostavite komentar"></textarea>
    <select name="zadatak_id" id="zadatak_id">
        <?php foreach ($zadaci as $zadatak) : ?>
        <option value="<?=$zadatak->id ?>"><?=$zadatak->naslov?></option>
        <?php endforeach ?>
    </select>
    <input class="button" type="submit" value="Snimi">
</form>
<br><br>
<table>
    <thead>
    <tr>
        <th>Id</th>
        <th>Sadrzaj komentara</th>
        <th>Zadatak kom pripada komentar</th>
        <th>Korisnik koji je ostavio komentar</th>
        <th>Vreme</th>
        <th>Obrisi</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($komentari as $komentar) :?>
    <tr>
        <td><?=$komentar->id?></td>
        <td><?=$komentar->sadrzaj?></td>
        <td><?=$komentar->getZadatak()->naslov?></td>
        <td><?=$komentar->getKorisnik()->ime_prezime?></td>
        <td><?=$komentar->formatirano_vreme()?></td>
        <td>
            <button id="obrisi_<?= $komentar->id ?>" class="brisanje">Obrisi</button>
        </td>


    </tr>
    <?php endforeach ?>
    </tbody>
</table>
