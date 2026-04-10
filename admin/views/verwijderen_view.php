<h1>Item verwijderen</h1>
<?php
if ($rows > 0) {
    $row = $result[0];
    ?>
    <dl>
        <dt><strong>Gerechtnaam:</strong></dt>
        <dd><?= $row['Gerechtnaam']?></dd>
        <dt><strong>Beschrijving:</strong></dt>
        <dd><?= $row['Beschrijving']?></dd>
        <dt><strong>Prijs:</strong></dt>
        <dd><?= $row['Prijs']?></dd>
    </dl>
    <p>Are you sure?
        <a href="./verwijder_verwerk.php?ID=<?=$row['ID']?>">JA</a></p>
<?php } else { ?>
    <p>Geen item gevonden</p>
<?php } ?>