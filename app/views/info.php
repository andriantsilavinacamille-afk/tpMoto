<?php ob_start(); ?>
<?php if($message != null ) {?>
    <p style="color: green;"><?= $message ?></p>
<?php } ?>
<h3>Info sur la moto numero : <?= $motos['id'] ?></h3>

<h4>Immatriculation : <?= $motos['immatriculation'] ?></h4>
<h4>Versement minimum: <?= $motos['versement_minimum'] ?></h4>

<h3>Period de panne de cette moto : </h3>
<form action="/infoMoto" method="post">
    <label for="date_jour">Date debut :</label><br>
    <input type="hidden" name="idMoto" value="<?= $motos['id'] ?>">
    <input type="date" id="date_jour" name="date_debut"
                value="<?= date('Y-m-d') ?>" required>
    <label for="date_jour">Date fin :</label><br>
    <input type="date" id="date_jour" name="date_fin"
                value="<?= date('Y-m-d') ?>" required>
    <button type="submit">Enregistrer</button>
</form>

<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
