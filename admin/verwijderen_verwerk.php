<?php

require('config.php');
$ID = $_GET['ID'];
try {
    $query = "DELETE FROM Gerechten WHERE ID = :ID";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':ID', $ID);
    $stmt->execute();
    include('gerechten_uitlezen.php');
} catch (PDOException $e) {
    echo "<p>Fout bij het verwijderen</p>";
}
