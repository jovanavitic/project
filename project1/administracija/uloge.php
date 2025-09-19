<?php
require_once __DIR__ . '/../tabele/Uloga.php';
$uloge = Uloga::getAll();
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(function () {
        $('.izmena').on('click', function () {
            var id = $(this).attr('id').split('_')[1];
            var red = $(this).parent().parent();
            var naziv = red.find('td')[1].innerHTML;
            var prioritet = red.find('td')[2].innerHTML;
            $('#naziv').val(naziv);
            $('#prioritet').val(prioritet);
            $('#uloga_id').val(id);
            $('form').attr('action', 'logika/izmeni_ulogu.php');
        })

        $('.brisanje').on('click', function () {
            var id = $(this).attr('id').split('_')[1];
            var red = $(this).parent().parent();
            $.ajax({
                'url': 'logika/obrisi_uloge.php',
                'method': 'post',
                'data': {
                    'id': id
                },
                'success': function (poruka) {
                    var p = JSON.parse(poruka);
                    if (p.status === 'uspesno') {
                        red.remove();
                    } else {
                        alert('Postoje korisnici za tu ulogu');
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
<h2>Dodajte ulogu</h2>
<form action="logika/dodaj_ulogu.php" method="post">
    <input type="text" name="naziv" id="naziv" placeholder="Dodajte naziv uloge">
    <input type="number" name="prioritet" id="prioritet" placeholder="Unesite prioritet uloge">
    <input class="button" type="submit" value="Snimi">
    <input type="hidden" name="uloga_id" id="uloga_id">
</form>

<table>
    <thead>
    <tr>
        <th>Id</th>
        <th>Naziv</th>
        <th>Prioritet</th>
        <th>Izmeni</th>
        <th>Obrisi</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($uloge as $uloga) :?>
    <tr>
        <td><?=$uloga->id?></td>
        <td><?=$uloga->naziv?></td>
        <td><?=$uloga->prioritet?></td>
        <td>
            <button id="izmeni_<?= $uloga->id ?>" class="izmena">Izmeni</button>
        </td>
        <td>
            <button id="obrisi_<?= $uloga->id ?>" class="brisanje">Obrisi</button>
        </td>
    </tr>
    <?php endforeach ?>
    </tbody>
</table>
