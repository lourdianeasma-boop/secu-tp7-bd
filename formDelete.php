<?php
// formDelete.php - TP7 exo 15 et 16
// formulaire pour supprimer une personne avec son id (slides 101 et 102)
// les name et id sont ceux demandés dans l'énoncé
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="carte">
        <h2>Supprimer une personne</h2>

        <!-- action="deletePerson.php" et method="POST" (slide 102) -->
        <form action="deletePerson.php" method="POST">
            <p>
                <label for="form_id">id:</label>
                <input type="number" name="valId" id="form_id" min="1" step="1" required>
            </p>
            <button type="submit" class="btn btn-supprimer">Supprimer</button>
            <!-- Annuler = retour à index.html (schéma du TP slide 44) -->
            <a class="btn btn-annuler" href="index.html">Annuler</a>
        </form>
    </div>
</body>
</html>
