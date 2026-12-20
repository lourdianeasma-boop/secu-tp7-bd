<?php
// updatePerson.php - TP7 exo 14 et 16
// on récupère les données de formUpdate.php et on modifie la personne qui a cet id (slides 96 à 99)

// si on arrive ici sans passer par le formulaire, on renvoie vers formUpdate.php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: formUpdate.php");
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
       . '<a class="btn btn-annuler" href="formUpdate.php">Retour</a></div></body></html>';
    exit;
}

// 1. on récupère les valeurs envoyées en POST (slide 98)
$id     = trim($_POST["valId"]     ?? "");
$nom    = trim($_POST["valNom"]    ?? "");
$prenom = trim($_POST["valPrenom"] ?? "");
$points = str_replace(",", ".", trim($_POST["valPoints"] ?? ""));

// 2. vérifications
if ($id === "" || $nom === "" || $prenom === "" || $points === "") {
    erreur("Tous les champs sont obligatoires.");
}
if (!ctype_digit($id)) {
    erreur("L'id doit être un entier positif.");
}
if (longueur($nom) > 20 || longueur($prenom) > 20) {
    erreur("Le nom et le prénom ne doivent pas dépasser 20 caractères.");
}
if (!is_numeric($points)) {
    erreur("Les points doivent être un nombre.");
}
$id     = (int) $id;
$points = (float) $points;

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

    // on regarde d'abord si l'id existe
    // (rowCount() donne 0 aussi quand on met les mêmes valeurs, donc je l'utilise pas ici)
    $check = $pdo->prepare("SELECT COUNT(*) FROM person WHERE id = :id");
    $check->execute([":id" => $id]);
    if ((int) $check->fetchColumn() === 0) {
        erreur("Il n'y a aucune personne avec l'id " . $id . ".");
    }

    // 4. la mise à jour (slides 96 à 99)
    $stmt = $pdo->prepare(
        "UPDATE person SET nom = :nom, prenom = :prenom, points = :points WHERE id = :id"
    );
    $stmt->execute([
        ":nom"    => $nom,
        ":prenom" => $prenom,
        ":points" => $points,
        ":id"     => $id
    ]);
} catch (PDOException $e) {
    erreur("Erreur MySQL : " . $e->getMessage());
}

// 5. redirection vers la page d'accueil (slide 93 et schéma du TP slide 44)
header("Location: index.html");
exit;
