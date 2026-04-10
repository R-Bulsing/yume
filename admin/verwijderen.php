<?php

require("config.php");

$ID = $_GET['ID'];


try {
    $query = "SELECT * FROM Gerechten WHERE ID = :ID";
    $stmt = $pdo->prepare($query);
    $stmt -> bindParam(':ID', $ID);
    $stmt->execute();

    $result = $stmt->fetchAll();


    $rows = count($result);
} catch (PDOException $e) {
    echo "It failed";
}
include ('views/verwijderen_view.php');