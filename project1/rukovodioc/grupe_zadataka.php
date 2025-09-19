<?php
require_once __DIR__ . '/../Tabele/Grupa.php';
$grupe = Grupa::getAll();
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
    $(function () {
        $('.brisanje').on('click', function () {
            var id = $(this).attr('id').split('_')[1];
            var red = $(this).parent().parent();
            $.ajax({
                'url': 'logika/obrisi_grupu.php',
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
            var naziv_grupe = red.find('td')[1].innerHTML;
            $('#naziv_grupe').val(naziv_grupe);
            $('#grupa_id').val(id);
            $('form').attr('action', 'logika/izmeni_grupu.php');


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
<h2>Grupe zadataka</h2>
<form action="logika/dodaj_grupu.php" method="post">
    <input type="text" name="naziv_grupe" id="naziv_grupe" placeholder="Dodajte naziv grupe">
    <input class="button" type="submit" value="Snimi">
    <input type="hidden" name="grupa_id" id="grupa_id">
</form>

<table>
    <thead>
    <tr>
        <th>Id</th>
        <th>Naziv grupe</th>
        <th>Izmeni</th>
        <th>Obrisi</th>
    </tr>
    </thead>

    <tbody>
    <?php foreach ($grupe as $grupa) :?>
    <tr>
        <td><?=$grupa->id?></td>
        <td><?=$grupa->naziv_grupe?></td>
        <td>
            <button id="izmeni_<?= $grupa->id ?>" class="izmena">Izmeni</button>
        </td>
        <td>
            <button id="obrisi_<?= $grupa->id ?>" class="brisanje">Obrisi</button>
        </td>
    </tr>
    <?php endforeach ?>
    </tbody>
</table>