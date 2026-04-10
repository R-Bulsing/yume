<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Yume - ramen restaurant</title>
    <link rel="icon" type="image/x-icon" sizes="32x32" href="images/yume.ico">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/form.css">
<!--    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">-->
    <script src="https://kit.fontawesome.com/7c3398e338.js" crossorigin="anonymous"></script>
    <script defer src="js/script.js"></script>
</head>
<body>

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
        <a href="menu.php">Menu</a>
        <a href="contact.html">Contact</a>
    </div>
</section>

<section class="banner">
    <h1>Bestelpagina</h1>
</section>

<?php
// Haal de gegevens uit de URL (GET)
$gerecht_id = isset($_GET['id']) ? $_GET['id'] : '';
$gerecht    = isset($_GET['gerecht']) ? $_GET['gerecht'] : '';
$prijs      = isset($_GET['prijs']) ? $_GET['prijs'] : '';
?>

<div class="form">
    <form id="form" action="bestel_verwerk.php" method="post">
        <input type="hidden" name="gerecht_id" value="<?= htmlspecialchars($gerecht_id) ?>">

        <label for="gerecht">Gekozen gerecht</label>
        <input class="input" type="text" name="gerecht" value="<?= htmlspecialchars($gerecht) ?>" readonly>

        <label for="aantal">Aantal</label>
        <input class="input" type="number" name="aantal" value="1" min="1" required>

        <label for="email">E-mail</label>
        <input class="input" type="email" name="email" placeholder="email@example.com" required>

        <label for="adres">Adres</label>
        <input class="input" type="text" name="adres" placeholder="straat 123" required>

        <input class="submit" type="submit" value="Opslaan">
    </form>
</div>

<section class="footer">
    <p>© 2026 YUME Ramen. Alle rechten voorbehouden.</p>
</section>

</body>
</html>