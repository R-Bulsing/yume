<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gerechten</title>
</head>
<body>
<h1>Bestellingen</h1>
<?php
if ($rows > 0) { ?>
    <ul>
        <?php foreach ($result as $row) { ?>
            <li>
                <strong>Gerechtnaam:</strong> <?= $row['Gerechtnaam'] ?><br>
                <strong>Beschrijving:</strong></strong> <?= $row['Beschrijving'] ?> <br>
                <strong>Prijs:</strong> <?= $row['Prijs'] ?><br>
                <strong>Klantmail:</strong> <?= $row['Klantmail'] ?><br>
                <strong>Adres:</strong> <?= $row['Adres'] ?><br>
                <strong>Aantal:</strong> <?= $row['Aantal'] ?><br>
            </li>
            <br><br>
            <hr>
        <?php } ?>
    </ul>
<?php } else { ?>
    <p>Geen resultaten gevonden</p>
<?php } ?>
</body>
</html>