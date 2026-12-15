<table border="1" width="600px">
    <thead>
        <tr>
            <th>immatricule</th>
            <th>mois</th>
            <th>panne (en %)</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($lesPanne as $p) { ?>
            <tr>
                <td><?= $p['immatriculation'] ?></td>
                <td><?= $p['mois'] ?></td>
                <td><?= $p['taux_panne_pct'] ?>%</td>
            </tr>
        <?php } ?>
    </tbody>
</table>