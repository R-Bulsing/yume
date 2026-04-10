<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'config.php';

$query = "SELECT * FROM Gerechten";
$stmt = $pdo->prepare($query);
$stmt->execute();


$result = $stmt->fetchAll();


$rows = count($result);

include 'views/gerechten_uitlezen_view.php';