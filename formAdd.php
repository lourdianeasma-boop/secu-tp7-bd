<?php
// formAdd.php - TP7 exo 13 et 16
// formulaire pour ajouter une personne (slides 90 et 91)
// les name et id sont ceux demandés dans l'énoncé
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ajouter une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="carte">
        <h2>Ajouter une personne</h2>

        <!-- action="addPerson.php" et method="POST" (slide 90) -->
        <form action="addPerson.php" method="POST">
            <p>
                <label for="form_nom">Nom:</label>
                <input type="text" name="valNom" id="form_nom" maxlength="20" required>
            </p>
            <p>
                <label for="form_prenom">Prénom:</label>
                <input type="text" name="valPrenom" id="form_prenom" maxlength="20" required>
            </p>
            <p>
                <label for="form_points">Points:</label>
                <input type="number" name="valPoints" id="form_points" step="any" required>
            </p>
            <button type="submit" class="btn btn-ajouter">Insérer</button>
            <!-- Annuler = retour à index.html (schéma du TP slide 44) -->
            <a class="btn btn-annuler" href="index.html">Annuler</a>
        </form>
    </div>
</body>
</html>
