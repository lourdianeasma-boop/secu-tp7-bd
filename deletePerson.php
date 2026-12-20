<?php
// deletePerson.php - TP7 exo 15 et 16
// on récupère l'id de formDelete.php et on supprime la personne correspondante (slides 101 à 103)

// si on arrive ici sans passer par le formulaire, on renvoie vers formDelete.php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formDelete.php");
    exit;
}

// affiche un message d'erreur et on arrête tout
function erreur($message) {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Erreur</title>'
       . '<link rel="stylesheet" href="style.css"></head><body><div class="carte">'
       . '<h2 class="erreur">Erreur</h2><p>' . htmlspecialchars($message) . '</p>'
       . '<a class="btn btn-annuler" href="formDelete.php">Retour</a></div></body></html>';
    exit;
}

// 1. on récupère l'id envoyé en POST (slide 103)
$id = trim($_POST["valId"] ?? "");

// 2. l'id doit être un entier positif
if ($id === "" || !ctype_digit($id)) {
    erreur("L'id doit être un entier positif.");
}
$id = (int) $id;

// 3. connexion à MySQL avec PDO (slides 80 à 82)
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

    // 4. suppression (slides 101 à 103)
    $stmt = $pdo->prepare("DELETE FROM person WHERE id = :id");
    $stmt->execute([":id" => $id]);

    // si aucune ligne supprimée, c'est que l'id n'existe pas
    if ($stmt->rowCount() === 0) {
        erreur("Il n'y a aucune personne avec l'id " . $id . ".");
    }
} catch (PDOException $e) {
    erreur("Erreur MySQL : " . $e->getMessage());
}

// 5. redirection vers la page d'accueil (slide 93 et schéma du TP slide 44)
header("Location: index.html");
exit;
