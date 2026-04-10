<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Toevoegen</title>
</head>
<body>
<h1>Voeg hier een nieuw item toe:</h1>

<form action="post1_process.php" method="POST">

    <label for="Gerechtnaam">Gerechtnaam:</label>
    <input type="text" id="Gerechtnaam" name="Gerechtnaam" required>
    <br><br>

    <label for="Beschrijving">Beschrijving:</label>
    <input type="text" id="Beschrijving" name="Beschrijving" required>
    <br><br>

    <label for="Prijs">Prijs:</label>
    <input type="text" id="Prijs" name="Prijs" required>
    <br><br>
    <input type="submit" value="Submit">
</form>
</body>
</html>