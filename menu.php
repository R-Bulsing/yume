<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require 'admin/config.php';

$query = "SELECT * FROM Gerechten";
$stmt = $pdo->prepare($query);

if (!$stmt) {
    die("Prepare failed");
}

$success = $stmt->execute();

if (!$success) {
    die("Execute failed");
}

$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

//var_dump($result);

include 'menu_view.php';