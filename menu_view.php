<!DOCTYPE html>
<html lang="en">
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
        <a href="menu_view.php" class="active">Menu</a>
        <a href="contact.html">Contact</a>
    </div>
</section>

<h1>Menu</h1>
<section class="cards">
    <?php foreach ($result as $item): ?>
        <div class="card">
            <h3><?= htmlspecialchars($item['Gerechtnaam']) ?></h3>
            <p><?= htmlspecialchars($item['Beschrijving']) ?></p>
            <p>Prijs: € <?= htmlspecialchars($item['Prijs']) ?></p>
            <a href="bestel.php?id=<?= $item['ID'] ?>&gerecht=<?= urlencode($item['Gerechtnaam']) ?>&prijs=<?= $item['Prijs'] ?>" class="btn">Bestellen</a>
        </div>
    <?php endforeach; ?>
</section>

<section class="footer">
    <p>© 2026 YUME Ramen. Alle rechten voorbehouden.</p>
</section>

</body>
</html>