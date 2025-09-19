<?php
require_once __DIR__ . '/../Tabele/Zadatak.php';
require_once __DIR__ . '/../Tabele/Grupa.php';
$zadaci = Zadatak::getAll();
$grupe = Grupa::getAll();
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(function () {
        $('.brisanje').on('click', function () {
            //location.reload(true);
            var id = $(this).attr('id').split('_')[1];
            var red = $(this).parent().parent();
            $.ajax({
                'url': 'logika/obrisi_zadatak_admin.php',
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

        $('.izmena').on('click', function () {
            var id = $(this).attr('id').split('_')[1];
            var red = $(this).parent().parent();
            var naslov = red.find('td')[1].innerHTML;
            var opis = red.find('td')[2].innerHTML;
            var prioritet_z = red.find('td')[3].innerHTML;
            var grupa_zadataka_id = red.find('td')[4].getAttribute('data-grupazadatakaid');
            $('#naslov').val(naslov);
            $('#opis').val(opis);
            $('#prioritet_z').val(prioritet_z);
            $('#grupa_zadataka_id').val(grupa_zadataka_id);
            $('#zadatak_id').val(id);
            $('form').attr('action', 'logika/izmeni_zadatak.php');


        })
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

    img {
    width: 150px;
    height: 150px;
    object-fit: cover;
}


</style>
<h2>Dodajte zadatke</h2>
<form class="form" action="logika/dodaj_zadatak.php" method="post" enctype="multipart/form-data">
    <input type="text" name="naslov" id="naslov" placeholder="Dodajte naslov">
    <input type="number" name="prioritet_z" id="prioritet_z" placeholder="Dodajte prioritet">
    <textarea name="opis" id="opis" placeholder="Napisite opis zadatka"></textarea>
    <select name="grupa_zadataka_id" id="grupa_zadataka_id">
        <?php foreach ($grupe as $grupa) : ?>
        <option value="<?=$grupa->id ?>"><?=$grupa->naziv_grupe ?></option>
        <?php endforeach ?>
    </select>

    <input type="file" name="slika" id="slika">

    <input class="button" type="submit" value="Snimi">
    <input type="hidden" name="zadatak_id" id="zadatak_id">
</form>
<br><br>
<table>
    <thead>
    <tr>
        <th>Id</th>
        <th>Naslov</th>
        <th>Opis</th>
        <th>Priritet</th>
        <th>Grupa zadataka</th>
        <th>Slika</th>
        <th>Izmeni</th>
        <th>Obrisi</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($zadaci as $zadatak) :?>
    <tr>
        <td><?=$zadatak->id?></td>
        <td><?=$zadatak->naslov?></td>
        <td><?=$zadatak->opis?></td>
        <td><?=$zadatak->prioritet_z?></td>
        <td data-grupazadatakaid="<?=$zadatak->getGrupuZadataka()->id?>"><?=$zadatak->getGrupuZadataka()->naziv_grupe?></td>
        <td>
            <?php if(!empty($zadatak->slika) && $zadatak->slika !== null): ?>
            <img src="<?= $zadatak->slika?>" alt="<?= $zadatak->naslov?>">
            <?php endif ?>
        </td>
        <td>
            <button id="izmeni_<?= $zadatak->id ?>" class="izmena">Izmeni</button>
        </td>
        <td>
            <button id="obrisi_<?= $zadatak->id ?>" class="brisanje">Obrisi</button>
        </td>
    </tr>
    <?php endforeach ?>
    </tbody>
</table>