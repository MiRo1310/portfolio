<?php
// Klasse laden
require_once 'file.php';

// Objekt der Klasse erstellen (aufrufen)
$meineInstanz = new FileReader('text.txt');

// Methode aufrufen
$gruß = $meineInstanz->readFile();
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <title>Meine Seite</title>
</head>
<body>

<h1>Hallo Welt!</h1>

<?php
    echo "<p>Das ist PHP innerhalb von HTML.</p>";
?>
<h1><?php echo $gruß; ?></h1>

</body>
</html>
