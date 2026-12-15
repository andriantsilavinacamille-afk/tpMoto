<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>
<body>
    <h1>Formulaire tournee</h1>

    <form action="/formulaire" method="POST">

        <p>
            <label for="date_jour">Date d'affectation :</label><br>
            <input type="date" id="date_jour" name="date_jour"
                value="<?= htmlspecialchars($old['date_jour'] ?? date('Y-m-d')) ?>" required>
        </p>
        <p>
            <label for="id_affectation">Moto :</label><br>
            <select id="id_affectation" name="id_moto" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($motos as $m): ?>
                <option value="<?= $m['id'] ?>">
                <?= $m['immatriculation'] ?>
                </option>
            <?php endforeach; ?>
            </select>
        </p>
        <p>
            <label for="id_affectation">Livreur :</label><br>
            <select id="id_affectation" name="id_livreur" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($livreurs as $l): ?>
                <option value="<?= $l['id'] ?>">
                <?= $l['nom'] ?>
                </option>
            <?php endforeach; ?>
            </select>
        </p>


        <p>
            <label for="id_depot">Dépôt de départ :</label><br>
            <select id="id_depot" name="id_depot" required>
            <option value="">-- Choisir --</option>
            <?php foreach (($depots ?? []) as $d): ?>
                <option value="<?= $d['id'] ?>"
                <?= ($old['id_depot'] ?? '') == $d['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($d['nom']) ?>
                </option>
            <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="id_zone">Zone de livraison :</label><br>
            <select id="id_zone" name="id_zone" required>
            <option value="">-- Choisir --</option>
            <?php foreach (($zones ?? []) as $z): ?>
                <option value="<?= $z['id'] ?>"
                <?= ($old['id_zone'] ?? '') == $z['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($z['nom']) ?>
                </option>
            <?php endforeach; ?>
            </select>
        </p>

        <p>
            <label for="dateDebut">Date et heure de début :</label><br>
            <input type="datetime-local" id="dateDebut" name="dateDebut"
                value="<?= htmlspecialchars($old['dateDebut'] ?? '') ?>" required>
        </p>

        <p>
            <label for="dateFin">Date et heure de fin :</label><br>
            <input type="datetime-local" id="dateFin" name="dateFin"
                value="<?= htmlspecialchars($old['dateFin'] ?? '') ?>" required>
        </p>

        <p>
            <label for="recette">Montant de la recette (Ar) :</label><br>
            <input type="number" id="recette" name="recette" step="0.01" min="0"
                value="<?= htmlspecialchars($old['recette'] ?? '') ?>" required>
        </p>

        <p>
            <label for="carburant">Montant du carburant (Ar) :</label><br>
            <input type="number" id="carburant" name="carburant" step="0.01" min="0"
                value="<?= htmlspecialchars($old['carburant'] ?? '') ?>" required>
        </p>

        <button type="submit">Enregistrer</button>
    </form>
    
</body>
</html>