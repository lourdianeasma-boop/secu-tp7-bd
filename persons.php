<?php
// persons.php - TP7 exo 12
// affiche le contenu de la table person dans un tableau HTML (slides 83 à 88)

// paramètres de connexion (slide 81)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port . ";charset=utf8mb4";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Persons</title>
</head>
<body>
    <h1>Result:</h1>
    <?php
    try {
        // objet PDO (slide 82)
        $pdo  = new PDO($dsn, $user, $password, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        // la requête (slides 83 et 84)
        $stmt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

        // on affiche chaque ligne dans un tableau (slide 85)
        echo '<table border="1">';
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo '<tr>'
               . '<td>' . htmlspecialchars($row["id"])     . '</td>'
               . '<td>' . htmlspecialchars($row["nom"])    . '</td>'
               . '<td>' . htmlspecialchars($row["prenom"]) . '</td>'
               . '<td>' . htmlspecialchars($row["points"]) . '</td>'
               . '</tr>';
        }
        echo '</table>';
    } catch (PDOException $e) {
        echo '<p>Erreur MySQL : ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
    ?>
</body>
</html>
