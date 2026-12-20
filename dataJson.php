<?php
// dataJson.php - TP7 exo 16
// on lit la table person avec un SELECT (slides 83 et 84) et on renvoie le résultat en JSON
//   dataJson.php         -> JSON simple, c'est ce que index.html utilise
//   dataJson.php?view=1  -> page avec le JSON + console.table (bouton "Console Tableau")

// 1. connexion à MySQL avec PDO (slides 80 à 82)
$host     = "localhost";
$user     = "root";
$password = "";
$dbname   = "db_persons";
$port     = 3306;

// le DSN (slide 81)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port . ";charset=utf8mb4";

try {
    // objet PDO (slide 82)
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // 2. la requête SELECT (slides 83 à 85)
    $stmt = $pdo->query("SELECT id, nom, prenom, points FROM person ORDER BY id");

    // on met chaque ligne dans un tableau (avec les bons types pour le JSON)
    $personnes = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $personnes[] = [
            "id"     => (int) $row["id"],
            "nom"    => $row["nom"],
            "prenom" => $row["prenom"],
            "points" => (float) $row["points"]
        ];
    }
} catch (PDOException $e) {
    http_response_code(500);
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode(["erreur" => "Connexion ou requête MySQL impossible"]);
    exit;
}

// 3. affichage
if (isset($_GET["view"])) {
    // mode "Console Tableau" : une page HTML avec console.table
    $json = json_encode($personnes, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    $joli = json_encode($personnes, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Console Tableau</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="carte">
        <h2>Console Tableau</h2>
        <p>Le tableau est affiché dans la console du navigateur (F12 puis Console).</p>
        <pre class="json"><?= htmlspecialchars($joli) ?></pre>
        <!-- bouton Retour vers index.html (schéma du TP slide 44) -->
        <a class="btn btn-annuler" href="index.html">Retour</a>
    </div>
    <script>
        // on affiche les données dans la console
        console.table(<?= $json ?>);
    </script>
</body>
</html>
    <?php
} else {
    // mode normal : juste le JSON
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode($personnes, JSON_UNESCAPED_UNICODE);
}
