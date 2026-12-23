<?php
// Laddar config, Database och BucketList
$config = require 'config.php';
require 'classes/Database.php';
require 'classes/BucketList.php';

// Skapar anslutning
$database = new Database($config);
$db = $database->getConnection();
$bucketList = new BucketList($db);

// Variabel för felmeddelanden
$errors = [];

// Kollar om formuläret har skickats
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Hämtar värden från formuläret och tar bort mellanslag
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $priority = trim($_POST['priority'] ?? '');

    // Validering för namnet
    if ($name === '') {
        $errors[] = 'Du måste ange ett namn.';
    }

    // Validering för beskrivning
    if ($description === '') {
        $errors[] = 'Du måste ange en beskrivning.';
    }

    // Validering för prioritet
    if (!in_array($priority, ['1', '2', '3'])) {
        $errors[] = 'Du måste välja en prioritet (1–3).';
    }

    // Sparas i databasen om inga fel finns
    if (empty($errors)) {
        $bucketList->add($name, $description, (int)$priority);
        header('Location: bucketlist.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Min Bucketlist</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Min Bucketlist</h1>
        <nav>
            <ul>
                <li><a href="index.php">Start</a></li>
                <li><a href="bucketlist.php">Bucketlist</a></li>
                <li><a href="ai.php">AI</a></li>
            </ul>
        </nav>
    </header>
        <form method="post" action="bucketlist.php">
            <label for="name">Namn:</label>
            <input type="text" id="name" name="name">

            <label for="description">Beskrivning:</label>
            <textarea id="description" name="description"></textarea>

            <label for="priority">Prioritet:</label>
            <select id="priority" name="priority">
                <option value="1">Hög</option>
                <option value="2">Mellan</option>
                <option value="3">Låg</option>
            </select>

            <button type="submit">Lägg till</button>
        </form>

    <footer>
        <p>DT209G Moment 2</p>
    </footer>

</body>
</html>