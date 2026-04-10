<?php
require 'admin/config.php';
$query = "SELECT * FROM Bestellingen ORDER BY id DESC LIMIT 1";
$stmt = $pdo->prepare($query);
$stmt->execute();
$bestelling = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Yume - ramen restaurant</title>
    <link rel="icon" type="image/x-icon" sizes="32x32" href="images/yume.ico">
    <link rel="stylesheet" href="css/style.css">
    <script src="https://kit.fontawesome.com/7c3398e338.js" crossorigin="anonymous"></script>
    <script defer src="js/script.js"></script>
</head>
<body>

<?php
$query = "SELECT * FROM Bestellingen ORDER BY id DESC LIMIT 1";
$stmt = $pdo->prepare($query);
$stmt->execute();
$bestelling = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<section class="nav">
    <div class="logo">
        <a href="index.html">
            <img src="images/logo.png">
        </a>
    </div>

    <!-- Hamburger los -->
    <a href="javascript:void(0)" class="icon" onclick="toggleMenu()">
        <i class="fa-solid fa-bars" id="openIcon"></i>
        <i class="fa-solid fa-xmark" id="closeIcon"></i>
    </a>

    <div class="links" id="navLinks">
        <a href="index.html">Home</a>
        <a href="over.html">Over ons</a>
        <a class="active" href="menu.php">Menu</a>
        <a href="contact.html">Contact</a>
    </div>
</section>

<h1>Bedankt voor je bestelling! Hij wordt zo snel mogelijk bezorgt.</h1>

<div class="overzicht">
    <h2>Overzicht</h2>
    <?php if (!empty($bestelling)): ?>
        <div>
            <p>Aantal: <?= htmlspecialchars($aantal) ?></p>
            <p>Email: <?= htmlspecialchars($email) ?></p>
            <p>Adres: <?= htmlspecialchars($adres) ?></p>
        </div>
    <?php else: ?>
        <p>Geen bestelling gevonden.</p>
    <?php endif; ?>
    <a href="index.html" class="btn">Terug naar home</a>
</div>


<section class="footer">
    <p>© 2026 YUME Ramen. Alle rechten voorbehouden.</p>
</section>

</body>
</html>