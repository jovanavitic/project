<!DOCTYPE html>
<html>
<head>
    <title>Pretrazite zadatak</title>
    <style>
        body {
            background-color: #ffffcc;
        }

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

        h3 {
            color: #b48608;
            font-family: 'Droid serif', serif;
            font-size: 20px;
            font-style: italic;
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
<center>
    <h3>Pretraga po prioritetu zadatka</h3>
    <form action="" method="post">
        <input type="number" name="prioritet_z" placeholder="Unesite prioritet zadatka">

        <input class="button" type="submit" name="search" value="Pretrazi">

    </form>
</center>

<?php
$connection = mysqli_connect("localhost", "root", "");
$db = mysqli_select_db($connection, 'project1');

if(isset($_POST['search'])) {
$p = $_POST['prioritet_z'];
$query = "SELECT * FROM zadaci where prioritet_z='$p' ";
$query_run = mysqli_query($connection, $query);

while($row = mysqli_fetch_array($query_run))
{
?>
<center>
    <p>Naslov i opis</p>
</center>
<center>
    <form action="" method="post">
        <input type="hidden" name="id" value="<?php echo $row['id'] ?>"/>
        <input type="text" size="50" name="naslov" value="<?php echo $row['naslov'] ?>"/>
        <input type="text" size="50" name="opis" value="<?php echo $row['opis'] ?>"/>
    <!-- <input type="text" name="prioritet_z" value="<?php //echo $row['prioritet_z'] ?>" /> -->
    <!-- <input type="text" name="slika" value="<?php //echo $row['slika'] ?>" /> -->
    <!-- <input type="text" name="datum" value="<?php //echo $row['datum'] ?>" /> -->
    </form>
</center>
<?php
}

}

?>

</body>
</html>
