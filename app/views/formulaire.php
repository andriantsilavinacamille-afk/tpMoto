<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>
<body>
    <h1>Formulaire</h1>

    <form action="submit.php" method="POST">
        <label for="dateDebut">Date et heure de début :</label>
        <input type="datetime-local" id="dateDebut" name="dateDebut" required><br><br>

        <label for="dateFin">Date et heure de fin :</label>
        <input type="datetime-local" id="dateFin" name="dateFin" required><br><br>

        <label for="recette">Montant de la recette :</label>
        <input type="number" id="recette" name="recette" required><br><br>

        <label for="carburant">Montant du carburant :</label>
        <input type="number" id="carburant" name="carburant" required><br><br>

        <input type="submit" value="Enregistrer">
    </form>
    
</body>
</html>