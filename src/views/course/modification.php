<?php ob_start() ?>

<?php if ($coach != NULL) : ?>

<?php if (isset($errors["global"])) : ?>
    <p class="global_error"><?= $errors["global"] ?></p>
<?php endif; ?>

<form action="" method="post">
    <?php renderTemplate("formInput", [
        "name" => "fullname",
        "value" => $coach->getFullName(),
        "error" => isset($errors["fullname"]) ? $errors["fullname"] : ""
    ]) ?>

    <?php renderTemplate("formInput", [
        "name" => "speciality",
        "value" => $coach->getSpeciality(),
        "error" => isset($errors["speciality"]) ? $errors["speciality"] : ""
    ]) ?>

    <button type="submit">Sauvegarder</button>
</form>

<?php else: ?>

<a href="/">Retour à l'acceuil</a>

<?php endif;?>

<?php
renderTemplate('default', [
	'title' => 'Midification d\'un cour',
	'css' => 'coursesRegistration',
	'content' => ob_get_clean(),
]);
?>