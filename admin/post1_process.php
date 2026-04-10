<?php

require("config.php");

$afzender = $_SERVER['HTTP_REFERER'];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["Gerechtnaam"]) && isset($_POST["Beschrijving"]) && isset($_POST["Prijs"]) && $afzender == "https://101934.stu.sd-lab.nl/beroeps/beroeps2/admin/gerechten_toevoegen.php") {
    $Gerechtnaam = $_POST["Gerechtnaam"];
    $Beschrijving = $_POST["Beschrijving"];
    $Prijsstring = $_POST["Prijs"];
    $Prijs = floatval($Prijsstring);
    try{

        $query = "INSERT INTO Gerechten (Gerechtnaam, Beschrijving, Prijs)
VALUES (:Gerechtnaam, :Beschrijving, :Prijs)";


        $stmt = $pdo->prepare($query);

        $stmt->execute([
            'Gerechtnaam' => $Gerechtnaam,
            'Beschrijving' => $Beschrijving,
            'Prijs' => $Prijs,
        ]);

        if ($stmt->rowCount()) {
            $resultaat = "{$Gerechtnaam} is aangemaakt!";
        } else {
            $resultaat = "Fout bij het toevoegen.";
        }
        header("Location: gerechten_uitlezen.php");
    }
    catch(PDOException $e){
        $resultaat = "Fout bij toevoegen";
    }
}
else{
    $resultaat = "Foutmelding bij versturen formulier";
}