<?php ob_start() ?>

<?php if ($coach != NULL) : ?>

<?php if (isset($errors["global"])) : ?>
    <p class="global_error"><?= $errors["global"] ?></p>
<?php endif; ?>

<form action="" method="post">
    <?php if (isset($errors["fullname"])) : ?>
        <p><?= $errors["fullname"] ?></p>
    <?php endif; ?>
    <label for="fullname">Nom entier</label>
    <input type="text" name="fullname" id="fullname" required value="<?=$coach->getFullName()?>">

    <?php if (isset($errors["speciality"])) : ?>
        <p><?= $errors["speciality"] ?></p>
    <?php endif; ?>
    <label for="speciality">Spécialité</label>
    <input type="text" name="speciality" id="speciality" required value="<?=$coach->getSpeciality()?>">

    <button type="submit">Sauvegarder</button>
</form>

<?php else: ?>

<a href="/">Retour à l'acceuil</a>

<?php endif;?>

<?php
renderTemplate('default', [
	'title' => 'Modification d\'un coach',
	'css' => 'coachRegistration',
	'content' => ob_get_clean(),
]);
?>