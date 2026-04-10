<?php

require 'config.php';

$query = "SELECT *
FROM Bestellingen, Bestelregel, Gerechten
WHERE Bestellingen.ID = Bestelregel.BID
AND Gerechten.ID = Bestelregel.GID";
$stmt = $pdo->prepare($query);
$stmt->execute();


$result = $stmt->fetchAll();


$rows = count($result);

include 'views/bestelling_uitlezen_view.php';