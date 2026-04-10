<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require 'admin/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $adres = $_POST['adres'];
    $gerechtID = $_POST['gerecht_id']; // Komt dit wel uit een <input type="hidden">?
    $aantal = $_POST['aantal'];

    try {
        // toevoegen aan Bestellingen
        $queryBestel = "INSERT INTO Bestellingen (Klantmail, Adres) VALUES (:email, :adres)";
        $stmt = $pdo->prepare($queryBestel);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':adres', $adres);
        $stmt->execute();
        $bestelID = $pdo->lastInsertId();

        // toevoegen aan Bestelregel
        $query = "INSERT INTO Bestelregel (BID, GID, Aantal) VALUES (:bid, :gid, :aantal)";
        $stmt = $pdo->prepare($query);
        $stmt->execute([
            ':bid' => $bestelID,
            ':gid' => $gerechtID,
            ':aantal' => $aantal
        ]);
        $result = "Bestelling én details succesvol opgeslagen!";

    } catch (PDOException $e) {
        $result = "Fout bij opslaan: " . $e->getMessage();
    }
}

include 'bestel_verwerk_view.php';