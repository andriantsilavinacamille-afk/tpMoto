<?php ob_start(); ?>
<a href="/panne">Voir taux de panne</a>
<h1>Liste des motos</h1>
<form action="/" method="get">
    <label for="date">Motos disponibles le :</label>
    <input type="date" id="date" name="date" value="<?= htmlspecialchars($date ?? '') ?>">
    <button type="submit">Filtrer</button>
    <a href="/">Réinitialiser</a>
</form>
<table>
<thead>
<tr><th>#</th><th>Immatriculation</th><th>Versement minimum</th></tr>
<?php foreach ($motos as $m): ?>
</thead>
<tbody id="resultats">
<tr>
  <td><?= $m['id'] ?></td>
  <td><?= htmlspecialchars($m['immatriculation']) ?></td>
  <td><?= number_format((float) $m['versement_minimum'], 0, ',', ' ') ?> Ar</td>
  <td><a href="/infoMoto?id=<?= $m['id'] ?>">Voir plus</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
