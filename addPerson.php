<?php
// addPerson.php - TP7 exo 13 et 16
// on récupère les données du formulaire formAdd.php et on les insère dans la table person (slides 90 à 94)

// si on arrive ici sans passer par le formulaire, on renvoie vers formAdd.php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formAdd.php");
    exit;
}

// compte le nombre de caractères (marche aussi avec les accents)
function longueur($texte) {
    return preg_match_all('/./us', $texte);
}

// affiche un message d'erreur et on arrête tout
function erreur($message) {
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><title>Erreur</title>'
       . '<link rel="stylesheet" href="style.css"></head><body><div class="carte">'
       . '<h2 class="erreur">Erreur</h2><p>' . htmlspecialchars($message) . '</p>'
       . '<a class="btn btn-annuler" href="formAdd.php">Retour</a></div></body></html>';
    exit;
}

// 1. on récupère les valeurs envoyées en POST (les noms sont ceux du formulaire)
$nom    = trim($_POST["valNom"]    ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = str_replace(",", ".", trim($_POST["valPoints"] ?? ""));  // pour accepter 13,5

// 2. on vérifie que tout est bon avant d'insérer
if ($nom === "" || $prenom === "" || $points === "") {
    erreur("Tous les champs sont obligatoires.");
}
if (longueur($nom) > 20 || longueur($prenom) > 20) {
    erreur("Le nom et le prénom ne doivent pas dépasser 20 caractères.");
}
if (!is_numeric($points)) {
    erreur("Les points doivent être un nombre.");
}
$points = (float) $points;

// 3. connexion à MySQL avec PDO (slides 80 à 82)
$host     = "localhost";
$user     = "root";
$password = "";          // vide
$dbname   = "db_persons";
$port     = 3306;

// le DSN (slide 81)
$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";port=" . $port . ";charset=utf8mb4";

try {
    // on crée l'objet PDO (slide 82)
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    // 4. insertion (slides 91 à 94)
    // l'id n'est pas auto-incrémenté (exo 6) donc on prend le plus grand id + 1
    $pdo->beginTransaction();
    $id = (int) $pdo->query("SELECT COALESCE(MAX(id), 0) + 1 FROM person FOR UPDATE")->fetchColumn();

    // requête préparée pour éviter les injections SQL
    $stmt = $pdo->prepare(
        "INSERT INTO person (id, nom, prenom, points) VALUES (:id, :nom, :prenom, :points)"
    );
    $stmt->execute([
        ":id"     => $id,
        ":nom"    => $nom,
        ":prenom" => $prenom,
        ":points" => $points
    ]);
    $pdo->commit();
} catch (PDOException $e) {
    if (isset($pdo) && $pdo->inTransaction()) { $pdo->rollBack(); }
    erreur("Erreur MySQL : " . $e->getMessage());
}

// 5. redirection vers la page d'accueil (slide 93 et schéma du TP slide 44)
header("Location: index.html");
exit;
